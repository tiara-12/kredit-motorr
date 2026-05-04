<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Kredit;
use Illuminate\Http\Request;

class AngsuranController extends Controller
{
    public function index(Kredit $kredit)
    {
        $kredit->load(['pengajuan.pelanggan','pengajuan.motor','angsuran']);
        return view('admin.angsuran.index', compact('kredit'));
    }

    public function store(Request $request, Kredit $kredit)
    {
        $data = $request->validate([
            'tanggal_bayar' => 'required|date',
            'total_bayar'   => 'required|numeric|min:1',
            'keterangan'    => 'nullable|string|max:500',
        ]);

        $angsuranKe = $kredit->angsuran()->count() + 1;

        Angsuran::create([
            'id_kredit'    => $kredit->id,
            'tanggal_bayar'=> $data['tanggal_bayar'],
            'angsuran_ke'  => $angsuranKe,
            'total_bayar'  => $data['total_bayar'],
            'keterangan'   => $data['keterangan'] ?? null,
        ]);

        // Update sisa kredit
        $newSisa = $kredit->sisa_kredit - $data['total_bayar'];
        $newSisa = max(0, $newSisa);

        $status = $newSisa <= 0 ? 'lunas' : $kredit->status_kredit;
        $kredit->update(['sisa_kredit' => $newSisa, 'status_kredit' => $status]);

        return redirect()->route('admin.kredit.show', $kredit)
            ->with('success', 'Angsuran berhasil dicatat.');
    }

    public function destroy(Kredit $kredit, Angsuran $angsuran)
    {
        // Restore sisa kredit
        $kredit->increment('sisa_kredit', $angsuran->total_bayar);

        if ($kredit->status_kredit === 'lunas') {
            $kredit->update(['status_kredit' => 'dicicil']);
        }

        $angsuran->delete();

        return redirect()->route('admin.kredit.show', $kredit)
            ->with('success', 'Angsuran berhasil dihapus.');
    }
}
