<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MetodePembayaran::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('metode_pembayaran', 'like', "%$s%")
                  ->orWhere('tempat_bayar', 'like', "%$s%");
        }
        $metodes = $query->get();
        return view('admin.master.metode_pembayaran', compact('metodes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'metode_pembayaran' => 'required|string|max:30',
            'tempat_bayar'      => 'nullable|string|max:50',
            'url_logo'          => 'nullable|string|max:255',
        ]);
        MetodePembayaran::create($data);
        return back()->with('success', 'Metode pembayaran ditambahkan.');
    }

    public function update(Request $request, MetodePembayaran $metodePembayaran)
    {
        $data = $request->validate([
            'metode_pembayaran' => 'required|string|max:30',
            'tempat_bayar'      => 'nullable|string|max:50',
            'url_logo'          => 'nullable|string|max:255',
        ]);
        $metodePembayaran->update($data);
        return back()->with('success', 'Metode pembayaran diperbarui.');
    }

    public function destroy(MetodePembayaran $metodePembayaran)
    {
        $metodePembayaran->delete();
        return back()->with('success', 'Metode pembayaran dihapus.');
    }
}
