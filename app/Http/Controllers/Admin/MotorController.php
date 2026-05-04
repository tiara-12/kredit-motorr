<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisMotor;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::with('jenisMotor');

        if ($request->filled('search')) {
            $query->where('nama_motor', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('jenis')) {
            $query->where('id_jenis', $request->jenis);
        }

        $motors   = $query->latest()->paginate(10)->withQueryString();
        $jenisAll = JenisMotor::all();

        return view('admin.motor.index', compact('motors', 'jenisAll'));
    }

    public function create()
    {
        $jenisAll = JenisMotor::all();
        return view('admin.motor.form', compact('jenisAll'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_motor'      => 'required|string|max:100',
            'id_jenis'        => 'required|exists:jenis_motor,id',
            'harga_jual'      => 'required|integer|min:1',
            'deskripsi_motor' => 'nullable|string',
            'warna'           => 'nullable|string|max:50',
            'kapasitas_mesin' => 'nullable|string|max:10',
            'tahun_produksi'  => 'nullable|string|max:4',
            'stok'            => 'required|integer|min:0',
            'foto_1'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'foto_2'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'foto_3'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        foreach (['foto_1','foto_2','foto_3'] as $foto) {
            if ($request->hasFile($foto)) {
                $data[$foto] = $request->file($foto)->store('motor', 'public');
            }
        }

        Motor::create($data);

        return redirect()->route('admin.motor.index')
            ->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor)
    {
        $jenisAll = JenisMotor::all();
        return view('admin.motor.form', compact('motor', 'jenisAll'));
    }

    public function update(Request $request, Motor $motor)
    {
        $data = $request->validate([
            'nama_motor'      => 'required|string|max:100',
            'id_jenis'        => 'required|exists:jenis_motor,id',
            'harga_jual'      => 'required|integer|min:1',
            'deskripsi_motor' => 'nullable|string',
            'warna'           => 'nullable|string|max:50',
            'kapasitas_mesin' => 'nullable|string|max:10',
            'tahun_produksi'  => 'nullable|string|max:4',
            'stok'            => 'required|integer|min:0',
            'foto_1'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'foto_2'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'foto_3'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        foreach (['foto_1','foto_2','foto_3'] as $foto) {
            if ($request->hasFile($foto)) {
                if ($motor->$foto) {
                    Storage::disk('public')->delete($motor->$foto);
                }
                $data[$foto] = $request->file($foto)->store('motor', 'public');
            }
        }

        $motor->update($data);

        return redirect()->route('admin.motor.index')
            ->with('success', 'Motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor)
    {
        foreach (['foto_1','foto_2','foto_3'] as $foto) {
            if ($motor->$foto) {
                Storage::disk('public')->delete($motor->$foto);
            }
        }
        $motor->delete();

        return redirect()->route('admin.motor.index')
            ->with('success', 'Motor berhasil dihapus.');
    }
}
