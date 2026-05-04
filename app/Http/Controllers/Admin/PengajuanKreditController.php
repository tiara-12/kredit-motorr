<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asuransi;
use App\Models\JenisCicilan;
use App\Models\Kredit;
use App\Models\Motor;
use App\Models\MetodePembayaran;
use App\Models\Pelanggan;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanKreditController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanKredit::with(['pelanggan', 'motor']);

        if ($request->filled('search')) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        $pengajuans   = $query->latest()->paginate(10)->withQueryString();
        $statusLabels = PengajuanKredit::statusLabel();

        return view('admin.pengajuan.index', compact('pengajuans', 'statusLabels'));
    }

    public function create()
    {
        $pelanggans   = Pelanggan::orderBy('nama_pelanggan')->get();
        $motors       = Motor::where('stok', '>', 0)->orderBy('nama_motor')->get();
        $jenisCicilan = JenisCicilan::orderBy('lama_cicilan')->get();
        $asuransis    = Asuransi::orderBy('nama_asuransi')->get();

        return view('admin.pengajuan.form', compact('pelanggans', 'motors', 'jenisCicilan', 'asuransis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal_pengajuan' => 'required|date',
            'id_pelanggan'      => 'required|exists:pelanggan,id',
            'id_motor'          => 'required|exists:motor,id',
            'harga_cash'        => 'required|integer|min:1',
            'dp'                => 'required|integer|min:0',
            'id_jenis_cicilan'  => 'required|exists:jenis_cicilan,id',
            'id_asuransi'       => 'required|exists:asuransi,id',
            'url_ktp'           => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_kk'            => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_npwp'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_slip_gaji'     => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_foto'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'keterangan_status' => 'nullable|string|max:255',
        ]);

        $calc = $this->calculateCredit(
            $data['harga_cash'],
            $data['dp'],
            $data['id_jenis_cicilan'],
            $data['id_asuransi']
        );

        $data['harga_kredit']            = $calc['harga_kredit'];
        $data['cicilan_per_bulan']       = $calc['cicilan_per_bulan'];
        $data['biaya_asuransi_per_bulan'] = $calc['biaya_asuransi_per_bulan'];
        $data['status_pengajuan']        = 'menunggu_konfirmasi';

        foreach (['url_ktp','url_kk','url_npwp','url_slip_gaji','url_foto'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('dokumen', 'public');
            }
        }

        PengajuanKredit::create($data);

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Pengajuan kredit berhasil dibuat.');
    }

    public function show(PengajuanKredit $pengajuan)
    {
        $pengajuan->load(['pelanggan','motor','jenisCicilan','asuransi','kredit.metodePembayaran']);
        $statusLabels = PengajuanKredit::statusLabel();
        $statusColors = PengajuanKredit::statusColor();
        $metodePembayarans = MetodePembayaran::all();

        return view('admin.pengajuan.show', compact('pengajuan','statusLabels','statusColors','metodePembayarans'));
    }

    public function edit(PengajuanKredit $pengajuan)
    {
        $pelanggans   = Pelanggan::orderBy('nama_pelanggan')->get();
        $motors       = Motor::orderBy('nama_motor')->get();
        $jenisCicilan = JenisCicilan::orderBy('lama_cicilan')->get();
        $asuransis    = Asuransi::orderBy('nama_asuransi')->get();

        return view('admin.pengajuan.form', compact('pengajuan','pelanggans','motors','jenisCicilan','asuransis'));
    }

    public function update(Request $request, PengajuanKredit $pengajuan)
    {
        $data = $request->validate([
            'status_pengajuan'  => 'required|in:menunggu_konfirmasi,diproses,dibatalkan_pembeli,dibatalkan_penjual,bermasalah,diterima',
            'keterangan_status' => 'nullable|string|max:255',
        ]);

        $pengajuan->update($data);

        if ($data['status_pengajuan'] === 'diterima' && !$pengajuan->kredit) {
            $cicilan = $pengajuan->jenisCicilan;
            Kredit::create([
                'id_pengajuan'          => $pengajuan->id,
                'id_metode_pembayaran'  => $request->id_metode_pembayaran,
                'tanggal_mulai'         => now()->toDateString(),
                'tanggal_selesai'       => now()->addMonths($cicilan->lama_cicilan)->toDateString(),
                'sisa_kredit'           => $pengajuan->harga_kredit,
                'status_kredit'         => 'dicicil',
            ]);
        }

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Status pengajuan diperbarui.');
    }

    public function destroy(PengajuanKredit $pengajuan)
    {
        foreach (['url_ktp','url_kk','url_npwp','url_slip_gaji','url_foto'] as $file) {
            if ($pengajuan->$file) {
                Storage::disk('public')->delete($pengajuan->$file);
            }
        }
        $pengajuan->delete();

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'harga_cash'       => 'required|integer',
            'dp'               => 'required|integer',
            'id_jenis_cicilan' => 'required|exists:jenis_cicilan,id',
            'id_asuransi'      => 'required|exists:asuransi,id',
        ]);

        $calc = $this->calculateCredit(
            $request->harga_cash,
            $request->dp,
            $request->id_jenis_cicilan,
            $request->id_asuransi
        );

        return response()->json($calc);
    }

    private function calculateCredit($hargaCash, $dp, $idJenisCicilan, $idAsuransi)
    {
        $jc = JenisCicilan::find($idJenisCicilan);
        $as = Asuransi::find($idAsuransi);

        $pokok           = $hargaCash - $dp;
        $hargaKredit     = $pokok * (1 + $jc->margin_kredit / 100);
        $cicilanPerBulan = $hargaKredit / $jc->lama_cicilan;
        $biayaAsuransi   = ($hargaCash * $as->margin_asuransi / 100) / $jc->lama_cicilan;

        return [
            'harga_kredit'             => round($hargaKredit),
            'cicilan_per_bulan'        => round($cicilanPerBulan),
            'biaya_asuransi_per_bulan' => round($biayaAsuransi),
            'total_per_bulan'          => round($cicilanPerBulan) + round($biayaAsuransi),
        ];
    }
}
