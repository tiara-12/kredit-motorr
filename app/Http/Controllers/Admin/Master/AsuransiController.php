<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Asuransi;
use Illuminate\Http\Request;

class AsuransiController extends Controller
{
    public function index(Request $request)
    {
        $query = Asuransi::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('nama_perusahaan', 'like', "%$s%")
                  ->orWhere('nama_asuransi', 'like', "%$s%");
        }
        $asuransis = $query->get();
        return view('admin.master.asuransi', compact('asuransis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => 'required|string|max:50',
            'nama_asuransi'   => 'required|string|max:50',
            'margin_asuransi' => 'required|numeric|min:0',
            'no_rekening'     => 'nullable|string|max:25',
            'url_logo'        => 'nullable|url|max:255',
        ]);
        Asuransi::create($data);
        return back()->with('success', 'Asuransi berhasil ditambahkan.');
    }

    public function update(Request $request, Asuransi $asuransi)
    {
        $data = $request->validate([
            'nama_perusahaan' => 'required|string|max:50',
            'nama_asuransi'   => 'required|string|max:50',
            'margin_asuransi' => 'required|numeric|min:0',
            'no_rekening'     => 'nullable|string|max:25',
            'url_logo'        => 'nullable|url|max:255',
        ]);
        $asuransi->update($data);
        return back()->with('success', 'Asuransi diperbarui.');
    }

    public function destroy(Asuransi $asuransi)
    {
        $asuransi->delete();
        return back()->with('success', 'Asuransi dihapus.');
    }
}
