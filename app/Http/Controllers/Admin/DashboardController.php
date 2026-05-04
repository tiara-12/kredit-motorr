<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\Motor;
use App\Models\Pelanggan;
use App\Models\PengajuanKredit;
use App\Models\Pengiriman;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [];
        $totalTagihan = 0;
        $pengajuanTerbaru = collect();
        $kreditMacet = collect();
        $pengirimanSaya = collect();

        if ($user->isKurir()) {
            $stats = [
                'total_tugas'    => Pengiriman::where('id_user_kurir', $user->id)->count(),
                'sedang_dikirim' => Pengiriman::where('id_user_kurir', $user->id)->where('status_kirim', 'sedang_dikirim')->count(),
                'sudah_tiba'     => Pengiriman::where('id_user_kurir', $user->id)->where('status_kirim', 'tiba')->count(),
            ];
            $pengirimanSaya = Pengiriman::with(['kredit.pengajuan.pelanggan', 'kredit.pengajuan.motor'])
                ->where('id_user_kurir', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $stats = [
                'total_pelanggan'  => Pelanggan::count(),
                'total_motor'      => Motor::count(),
                'pengajuan_baru'   => PengajuanKredit::where('status_pengajuan', 'menunggu_konfirmasi')->count(),
                'kredit_aktif'     => Kredit::where('status_kredit', 'dicicil')->count(),
                'kredit_macet'     => Kredit::where('status_kredit', 'macet')->count(),
                'kredit_lunas'     => Kredit::where('status_kredit', 'lunas')->count(),
            ];

            $pengajuanTerbaru = PengajuanKredit::with(['pelanggan', 'motor'])
                ->latest()
                ->take(5)
                ->get();

            $kreditMacet = Kredit::with(['pengajuan.pelanggan', 'pengajuan.motor'])
                ->where('status_kredit', 'macet')
                ->latest()
                ->take(5)
                ->get();

            $totalTagihan = Kredit::where('status_kredit', 'dicicil')->sum('sisa_kredit');
        }

        return view('admin.dashboard', compact(
            'stats', 'pengajuanTerbaru', 'kreditMacet', 'totalTagihan', 'pengirimanSaya'
        ));
    }
}
