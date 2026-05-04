<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Kredit;
use App\Models\PengajuanKredit;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class MidtransController extends Controller
{
    private string $serverKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->baseUrl   = config('midtrans.is_production')
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    private function getPaymentMethod($m): string
    {
        return match (strtoupper($m->metode_pembayaran ?? '')) {
            'BCA VA'  => 'bca',
            'BRI VA'  => 'bri',
            'BNI VA'  => 'bni',
            'MANDIRI' => 'mandiri',
            'QRIS'    => 'qris',
            'GOPAY'   => 'gopay',
            default   => strtolower($m->metode_pembayaran ?? ''),
        };
    }

    private function preparePayload($orderId, $amount, $pelanggan, $method)
    {
        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $amount,
            ],
            'customer_details' => [
                'first_name' => $pelanggan->nama_pelanggan,
                'email'      => $pelanggan->email ?? 'customer@ridepay.id',
                'phone'      => $pelanggan->no_telp ?? '',
            ],
        ];

        if (in_array($method, ['bca', 'bri', 'bni', 'mandiri'])) {
            $payload['payment_type'] = 'bank_transfer';
            if ($method === 'mandiri') {
                $payload['echannel'] = [
                    'bill_info1' => 'Pembayaran RidePay',
                    'bill_info2' => 'Motor'
                ];
                $payload['payment_type'] = 'echannel';
            } else {
                $payload['bank_transfer'] = ['bank' => $method];
            }
        } elseif ($method === 'gopay') {
            $payload['payment_type'] = 'gopay';
            $payload['gopay'] = ['enable_callback' => false];
        } elseif ($method === 'qris') {
            $payload['payment_type'] = 'qris';
            $payload['qris'] = ['acquirer' => 'gopay'];
        }

        return $payload;
    }

    public function charge(Request $request, Kredit $kredit)
    {
        $request->validate([
            'method_id'   => 'required|exists:metode_pembayaran,id',
            'total_bayar' => 'required|numeric|min:1',
        ]);

        $pelanggan = $kredit->pengajuan->pelanggan;
        $orderId   = 'RIDEPAY-' . $kredit->id . '-' . time();
        $m         = MetodePembayaran::find($request->method_id);
        $method    = $this->getPaymentMethod($m);
        $payload   = $this->preparePayload($orderId, $request->total_bayar, $pelanggan, $method);

        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->post("{$this->baseUrl}/charge", $payload);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . ($response->json()['status_message'] ?? 'Error Midtrans'),
            ], 422);
        }

        $result = $response->json();
        Session::put("midtrans_order_{$kredit->id}", [
            'order_id' => $orderId,
            'data'     => $result,
            'actions'  => $result['actions'] ?? []
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('customer.midtrans.payment', [$kredit->id, 'order_id' => $orderId, 'method_id' => $request->method_id])
        ]);
    }

    public function chargeDP(Request $request, PengajuanKredit $pengajuan)
    {
        $request->validate(['method_id' => 'required|exists:metode_pembayaran,id']);

        $orderId = "RIDEPAY-DP-{$pengajuan->id}-" . Auth::guard('customer')->id() . "-M{$request->method_id}";
        $m       = MetodePembayaran::find($request->method_id);
        $method  = $this->getPaymentMethod($m);
        $payload = $this->preparePayload($orderId, $pengajuan->dp, $pengajuan->pelanggan, $method);

        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->post("{$this->baseUrl}/charge", $payload);
        $result   = $response->json();

        if ($response->failed() && ($result['status_code'] ?? '') != '406') {
             return response()->json(['success' => false, 'message' => $result['status_message'] ?? 'Gagal membuat transaksi'], 422);
        }

        if ($response->failed() && ($result['status_code'] ?? '') == '406') {
            $statusRes = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->get("{$this->baseUrl}/{$orderId}/status");
            $result = $statusRes->json();
        }

        Session::put("midtrans_dp_{$pengajuan->id}", [
            'order_id' => $orderId,
            'data'     => $result,
            'actions'  => $result['actions'] ?? []
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('customer.pengajuan.midtrans.payment', [$pengajuan->id, 'order_id' => $orderId, 'method_id' => $request->method_id])
        ]);
    }

    public function paymentPage(Request $request, Kredit $kredit)
    {
        $orderId = $request->order_id;
        $session = Session::get("midtrans_order_{$kredit->id}");
        
        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->get("{$this->baseUrl}/{$orderId}/status");
        $data = $response->successful() ? $response->json() : ($session['data'] ?? null);

        if (!$data) {
            return redirect()->route('customer.kredit.show', $kredit->id)->with('error', 'Gagal memuat detail pembayaran.');
        }

        $m = MetodePembayaran::find($request->method_id);
        $this->recordInstallment($kredit, $data, $orderId, $request->method_id);

        $actions = collect($data['actions'] ?? $session['actions'] ?? []);
        
        return view('customer.kredit.payment', [
            'kredit'   => $kredit,
            'data'     => $data,
            'order_id' => $orderId,
            'method'   => $m->metode_pembayaran ?? 'Digital',
            'logo'     => $m->url_logo ?? null,
            'is_paid'  => in_array($data['transaction_status'] ?? '', ['settlement', 'capture']),
            'qr_url'   => $actions->firstWhere('name', 'generate-qr-code')['url'] ?? "https://api.sandbox.midtrans.com/v2/qris/{$orderId}/qr-code",
            'deep_link'=> $actions->firstWhere('name', 'deeplink-redirect')['url'] ?? null
        ]);
    }

    public function paymentPageDP(PengajuanKredit $pengajuan, Request $request)
    {
        $orderId = $request->order_id;
        $session = Session::get("midtrans_dp_{$pengajuan->id}");

        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->get("{$this->baseUrl}/{$orderId}/status");
        $data = $response->successful() ? $response->json() : ($session['data'] ?? null);

        if (!$data) {
            return redirect()->route('customer.pengajuan.show', $pengajuan->id)->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $m = MetodePembayaran::find($request->method_id);
        $isPaid = in_array($data['transaction_status'] ?? '', ['settlement', 'capture']);
        if ($isPaid) $this->activateCredit($pengajuan, $request->method_id);

        $actions = collect($data['actions'] ?? $session['actions'] ?? []);

        return view('customer.kredit.payment', [
            'kredit'   => $pengajuan,
            'data'     => $data,
            'order_id' => $orderId,
            'method'   => $m->metode_pembayaran ?? 'Digital',
            'logo'     => $m->url_logo ?? null,
            'is_paid'  => $isPaid,
            'qr_url'   => $actions->firstWhere('name', 'generate-qr-code')['url'] ?? "https://api.sandbox.midtrans.com/v2/qris/{$orderId}/qr-code",
            'deep_link'=> $actions->firstWhere('name', 'deeplink-redirect')['url'] ?? null
        ]);
    }

    public function status(Request $request, Kredit $kredit)
    {
        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->get("{$this->baseUrl}/{$request->order_id}/status");
        if ($response->failed()) return response()->json(['success' => false], 422);

        $result = $response->json();
        $this->recordInstallment($kredit, $result, $request->order_id, $request->method_id);
        return response()->json(['success' => true, 'data' => $result]);
    }

    public function statusDP(PengajuanKredit $pengajuan, Request $request)
    {
        $response = Http::withoutVerifying()->withBasicAuth($this->serverKey, '')->get("{$this->baseUrl}/{$request->order_id}/status");
        if ($response->failed()) return response()->json(['success' => false], 422);

        $data = $response->json();
        if (in_array($data['transaction_status'] ?? '', ['settlement', 'capture'])) {
            $this->activateCredit($pengajuan, $request->method_id);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    private function activateCredit(PengajuanKredit $pengajuan, $methodId)
    {
        if (!$pengajuan->kredit) {
            DB::transaction(function () use ($pengajuan, $methodId) {
                Kredit::create([
                    'id_pengajuan' => $pengajuan->id,
                    'id_metode_pembayaran' => $methodId,
                    'tanggal_mulai' => now(),
                    'tanggal_selesai' => now()->addMonths($pengajuan->jenisCicilan->lama_cicilan),
                    'sisa_kredit' => $pengajuan->harga_kredit,
                    'status_kredit' => 'dicicil',
                ]);
                $pengajuan->update(['status_pengajuan' => 'diterima']);
            });
        }
    }

    private function recordInstallment(Kredit $kredit, array $result, string $orderId, $methodId = null): void
    {
        if (in_array($result['transaction_status'] ?? '', ['settlement', 'capture'])) {
            $txId = $result['transaction_id'] ?? null;
            if ($txId && !Angsuran::where('midtrans_id', $txId)->exists()) {
                $bank = $result['va_numbers'][0]['bank'] ?? $result['payment_type'] ?? 'DIGITAL';
                Angsuran::create([
                    'id_kredit' => $kredit->id, 'id_metode_pembayaran' => $methodId,
                    'tanggal_bayar' => now()->toDateString(), 'angsuran_ke' => $kredit->angsuran()->count() + 1,
                    'total_bayar' => (float) ($result['gross_amount'] ?? 0), 'payment_method' => strtoupper($bank),
                    'midtrans_id' => $txId, 'biller_code' => $result['biller_code'] ?? null,
                    'bill_key' => $result['bill_key'] ?? null, 'keterangan' => "Pembayaran angsuran",
                ]);
                $newSisa = max(0, $kredit->sisa_kredit - $kredit->pengajuan->cicilan_per_bulan);
                $kredit->update(['sisa_kredit' => $newSisa, 'status_kredit' => $newSisa <= 0 ? 'lunas' : $kredit->status_kredit]);
            }
        }
    }
}
