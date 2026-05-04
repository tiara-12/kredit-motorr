<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class KreditController extends Controller
{
    public function index(Request $request)
    {
        $query = Kredit::with(['pengajuan.pelanggan', 'pengajuan.motor', 'metodePembayaran']);

        if ($request->filled('search')) {
            $query->whereHas('pengajuan.pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status_kredit', $request->status);
        }

        $kredits      = $query->latest()->paginate(10)->withQueryString();
        $statusColors = Kredit::statusColor();

        return view('admin.kredit.index', compact('kredits', 'statusColors'));
    }

    public function show(Kredit $kredit)
    {
        $kredit->load([
            'pengajuan.pelanggan',
            'pengajuan.motor',
            'pengajuan.jenisCicilan',
            'pengajuan.asuransi',
            'metodePembayaran',
            'angsuran',
            'pengiriman',
        ]);
        $statusColors      = Kredit::statusColor();
        $metodePembayarans = MetodePembayaran::all();

        return view('admin.kredit.show', compact('kredit', 'statusColors', 'metodePembayarans'));
    }

    public function updateStatus(Request $request, Kredit $kredit)
    {
        $data = $request->validate([
            'status_kredit'     => 'required|in:dicicil,macet,lunas',
            'keterangan_status' => 'nullable|string|max:255',
        ]);

        $kredit->update($data);

        return redirect()->route('admin.kredit.show', $kredit)
            ->with('success', 'Status kredit diperbarui.');
    }
}
