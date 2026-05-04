<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['kredit.pengajuan.pelanggan','kredit.pengajuan.motor']);

        if (auth()->user()->isKurir()) {
            $query->where('id_user_kurir', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status_kirim', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('no_invoice', 'like', '%' . $request->search . '%')
                  ->orWhereHas('kredit.pengajuan.pelanggan', function ($sq) use ($request) {
                      $sq->where('nama_pelanggan', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $pengirimens = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pengiriman.index', compact('pengirimens'));
    }

    public function create(Kredit $kredit)
    {
        $kredit->load(['pengajuan.pelanggan','pengajuan.motor']);
        $kurirs = User::where('role', 'kurir')->get();
        return view('admin.pengiriman.form', compact('kredit', 'kurirs'));
    }

    public function store(Request $request, Kredit $kredit)
    {
        $data = $request->validate([
            'no_invoice'     => 'required|string|max:255',
            'tanggal_kirim'  => 'required|date',
            'id_user_kurir'  => 'required|exists:users,id',
            'keterangan'     => 'nullable|string',
        ]);

        $kurir = User::findOrFail($data['id_user_kurir']);
        $data['nama_kurir']    = $kurir->name;
        $data['telepon_kurir'] = $kurir->phone ?? '-';
        $data['id_kredit']    = $kredit->id;
        $data['status_kirim'] = 'sedang_dikirim';

         Pengiriman::create($data);

        return redirect()->route('admin.kredit.show', $kredit)
            ->with('success', 'Data pengiriman berhasil dibuat.');
    }

    public function show(Pengiriman $pengiriman)
    {
        if (auth()->user()->isKurir() && $pengiriman->id_user_kurir !== auth()->id()) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk melihat pengiriman ini.');
        }

        $pengiriman->load(['kredit.pengajuan.pelanggan','kredit.pengajuan.motor']);
        return view('admin.pengiriman.show', compact('pengiriman'));
    }

    public function update(Request $request, Pengiriman $pengiriman)
    {
        if (auth()->user()->isKurir() && $pengiriman->id_user_kurir !== auth()->id()) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk mengubah pengiriman ini.');
        }

        $data = $request->validate([
            'status_kirim'  => 'required|in:sedang_dikirim,tiba',
            'tanggal_tiba'  => 'nullable|date',
            'keterangan'    => 'nullable|string',
            'bukti_foto'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            if ($pengiriman->bukti_foto) {
                Storage::disk('public')->delete($pengiriman->bukti_foto);
            }
            $data['bukti_foto'] = $request->file('bukti_foto')->store('pengiriman', 'public');
        }

        $pengiriman->update($data);

        return redirect()->route('admin.pengiriman.show', $pengiriman)
            ->with('success', 'Status pengiriman diperbarui.');
    }
}
