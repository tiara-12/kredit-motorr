<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Asuransi;
use App\Models\JenisCicilan;
use App\Models\Motor;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanKreditController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('customer')->user();
        $pengajuans = PengajuanKredit::with(['motor'])
            ->where('id_pelanggan', $pelanggan->id)
            ->latest()
            ->paginate(10);

        return view('customer.pengajuan.index', compact('pengajuans'));
    }

    public function show(PengajuanKredit $pengajuan)
    {
        if ($pengajuan->id_pelanggan !== Auth::guard('customer')->id()) {
            abort(403);
        }

        $pengajuan->load(['motor', 'jenisCicilan', 'asuransi', 'kredit']);
        return view('customer.pengajuan.show', compact('pengajuan'));
    }

    public function create(Request $request)
    {
        $motors = Motor::where('stok', '>', 0)->get();
        $jenisCicilan = JenisCicilan::all();
        $asuransis = Asuransi::all();

        $selectedMotorId = $request->id_motor;

        return view('customer.pengajuan.form', compact('motors', 'jenisCicilan', 'asuransis', 'selectedMotorId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_motor'          => 'required|exists:motor,id',
            'id_jenis_cicilan'  => 'required|exists:jenis_cicilan,id',
            'id_asuransi'       => 'required|exists:asuransi,id',
            'harga_cash'        => 'required|numeric',
            'dp'                => 'required|numeric',
            'url_ktp'           => 'required|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_kk'            => 'required|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_npwp'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_slip_gaji'     => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:2048',
            'url_foto'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $pelanggan = Auth::guard('customer')->user();
        
        $calc = $this->calculateCredit(
            $request->harga_cash, 
            $request->dp, 
            $request->id_jenis_cicilan, 
            $request->id_asuransi
        );

        $pengajuan = new PengajuanKredit($request->all());
        $pengajuan->id_pelanggan = $pelanggan->id;
        $pengajuan->status_pengajuan = 'menunggu_konfirmasi';
        $pengajuan->tanggal_pengajuan = now();
        $pengajuan->harga_kredit = $calc['harga_kredit'];
        $pengajuan->cicilan_per_bulan = $calc['cicilan_per_bulan'];
        $pengajuan->biaya_asuransi_per_bulan = $calc['biaya_asuransi_per_bulan'];

        foreach (['url_ktp', 'url_kk', 'url_npwp', 'url_slip_gaji', 'url_foto'] as $field) {
            if ($request->hasFile($field)) {
                $pengajuan->$field = $request->file($field)->store('pengajuan/' . $pelanggan->id, 'public');
            }
        }

        $pengajuan->save();

        return redirect()->route('customer.pengajuan.index')->with('success', 'Pengajuan Anda berhasil dikirim dan menunggu konfirmasi Admin.');
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'harga_cash'       => 'required|numeric',
            'dp'               => 'required|numeric',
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

        $bunga = ($hargaCash - $dp) * ($jc->margin_kredit / 100);
        $hargaKredit = ($hargaCash - $dp) + $bunga;
        $cicilanPerBulan = $hargaKredit / $jc->lama_cicilan;

        $biayaAsuransi = $hargaCash * ($as->margin_asuransi / 100);
        $biayaAsuransiPerBulan = $biayaAsuransi / $jc->lama_cicilan;

        return [
            'harga_kredit'              => round($hargaKredit),
            'cicilan_per_bulan'         => round($cicilanPerBulan),
            'biaya_asuransi_per_bulan'  => round($biayaAsuransiPerBulan),
            'total_per_bulan'           => round($cicilanPerBulan) + round($biayaAsuransiPerBulan),
        ];
    }
}
