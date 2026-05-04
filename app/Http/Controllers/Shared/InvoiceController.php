<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\PengajuanKredit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function installment(Angsuran $angsuran)
    {
        if (auth()->guard('customer')->check()) {
            if ($angsuran->kredit->pengajuan->id_pelanggan !== auth()->guard('customer')->id()) {
                abort(403);
            }
        }

        $data = [
            'type' => $angsuran->id_metode_pembayaran == 1 ? 'STRUK' : 'INVOICE',
            'no' => ($angsuran->id_metode_pembayaran == 1 ? 'STR' : 'INV') . '-RP-' . $angsuran->created_at->format('Y') . '-' . str_pad($angsuran->id, 5, '0', STR_PAD_LEFT),
            'title' => $angsuran->id_metode_pembayaran == 1 ? 'Struk Bukti Pembayaran' : 'Invoice Pembayaran Online',
            'payment' => $angsuran,
            'kredit' => $angsuran->kredit,
            'pengajuan' => $angsuran->kredit->pengajuan,
            'pelanggan' => $angsuran->kredit->pengajuan->pelanggan,
            'motor' => $angsuran->kredit->pengajuan->motor,
        ];

        $pdf = Pdf::loadView('shared.invoice.installment', $data);
        return $pdf->download($data['no'] . '.pdf');
    }

    public function dp(PengajuanKredit $pengajuan)
    {
        if (auth()->guard('customer')->check()) {
            if ($pengajuan->id_pelanggan !== auth()->guard('customer')->id()) {
                abort(403);
            }
        }
        
        $isAdmin = auth()->guard('web')->check();
        
        $data = [
            'type' => $isAdmin ? 'STRUK' : 'INVOICE',
            'no' => ($isAdmin ? 'STR' : 'INV') . '-DP-' . $pengajuan->created_at->format('Y') . '-' . str_pad($pengajuan->id, 5, '0', STR_PAD_LEFT),
            'title' => $isAdmin ? 'Struk Bukti Pembayaran DP' : 'Invoice Pembayaran DP Online',
            'pengajuan' => $pengajuan,
            'pelanggan' => $pengajuan->pelanggan,
            'motor' => $pengajuan->motor,
            'total_bayar' => $pengajuan->dp,
            'tanggal_bayar' => $pengajuan->updated_at,
            'is_dp' => true
        ];

        $pdf = Pdf::loadView('shared.invoice.dp', $data);
        return $pdf->download($data['no'] . '.pdf');
    }
}
