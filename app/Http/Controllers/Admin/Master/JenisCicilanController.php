<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\JenisCicilan;
use Illuminate\Http\Request;

class JenisCicilanController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisCicilan::withCount('pengajuanKredit');
        if ($request->filled('search')) {
            $query->where('lama_cicilan', 'like', "%{$request->search}%");
        }
        $cicilan = $query->get();
        return view('admin.master.jenis_cicilan', compact('cicilan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lama_cicilan'  => 'required|integer|min:1',
            'margin_kredit' => 'required|numeric|min:0',
        ]);
        JenisCicilan::create($data);
        return back()->with('success', 'Jenis cicilan berhasil ditambahkan.');
    }

    public function update(Request $request, JenisCicilan $jenisCicilan)
    {
        $data = $request->validate([
            'lama_cicilan'  => 'required|integer|min:1',
            'margin_kredit' => 'required|numeric|min:0',
        ]);
        $jenisCicilan->update($data);
        return back()->with('success', 'Jenis cicilan diperbarui.');
    }

    public function destroy(JenisCicilan $jenisCicilan)
    {
        $jenisCicilan->delete();
        return back()->with('success', 'Jenis cicilan dihapus.');
    }
}
