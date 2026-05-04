<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Kredit;
use App\Models\PengajuanKredit;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('customer')->user();

        $stats = [
            'total_pengajuan' => PengajuanKredit::where('id_pelanggan', $pelanggan->id)->count(),
            'kredit_aktif'    => Kredit::whereHas('pengajuan', function($q) use ($pelanggan) {
                                    $q->where('id_pelanggan', $pelanggan->id);
                                 })->where('status_kredit', 'dicicil')->count(),
            'total_angsuran'  => Angsuran::whereHas('kredit.pengajuan', function($q) use ($pelanggan) {
                                    $q->where('id_pelanggan', $pelanggan->id);
                                 })->count(),
            'sisa_tagihan'    => Kredit::whereHas('pengajuan', function($q) use ($pelanggan) {
                                    $q->where('id_pelanggan', $pelanggan->id);
                                 })->where('status_kredit', 'dicicil')->sum('sisa_kredit'),
        ];

        $pengajuanTerbaru = PengajuanKredit::with(['motor'])
            ->where('id_pelanggan', $pelanggan->id)
            ->latest()
            ->take(5)
            ->get();

        $cicilanTerbaru = Angsuran::with(['kredit.pengajuan.motor'])
            ->whereHas('kredit.pengajuan', function($q) use ($pelanggan) {
                $q->where('id_pelanggan', $pelanggan->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('stats', 'pengajuanTerbaru', 'cicilanTerbaru'));
    }
}
