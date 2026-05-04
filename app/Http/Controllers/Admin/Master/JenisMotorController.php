<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\JenisMotor;
use Illuminate\Http\Request;

class JenisMotorController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisMotor::withCount('motor');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('jenis', 'like', "%$s%")
                  ->orWhere('deskripsi_jenis', 'like', "%$s%");
        }
        $jenis = $query->get();
        return view('admin.master.jenis_motor', compact('jenis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis'          => 'required',
            'deskripsi_jenis'=> 'nullable|string|max:255',
            'image_url'      => 'nullable|url|max:255',
        ]);
        JenisMotor::create($data);
        return back()->with('success', 'Jenis motor berhasil ditambahkan.');
    }

    public function update(Request $request, JenisMotor $jenisMotor)
    {
        $data = $request->validate([
            'jenis'          => 'required',
            'deskripsi_jenis'=> 'nullable|string|max:255',
            'image_url'      => 'nullable|url|max:255',
        ]);
        $jenisMotor->update($data);
        return back()->with('success', 'Jenis motor diperbarui.');
    }

    public function destroy(JenisMotor $jenisMotor)
    {
        $jenisMotor->delete();
        return back()->with('success', 'Jenis motor dihapus.');
    }
}
