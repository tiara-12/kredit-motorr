<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        if ($request->filled('search')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('no_telp', 'like', '%' . $request->search . '%');
        }

        $pelanggans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('admin.pelanggan.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'password'       => 'nullable|string|min:6',
            'no_telp'        => 'nullable|string|max:15',
            'alamat_1'       => 'nullable|string|max:255',
            'kota_1'         => 'nullable|string|max:255',
            'provinsi_1'     => 'nullable|string|max:255',
            'kodepos_1'      => 'nullable|string|max:10',
            'alamat_2'       => 'nullable|string|max:255',
            'kota_2'         => 'nullable|string|max:255',
            'provinsi_2'     => 'nullable|string|max:255',
            'kodepos_2'      => 'nullable|string|max:10',
            'alamat_3'       => 'nullable|string|max:255',
            'kota_3'         => 'nullable|string|max:255',
            'provinsi_3'     => 'nullable|string|max:255',
            'kodepos_3'      => 'nullable|string|max:10',
            'foto'           => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pelanggan', 'public');
        }

        Pelanggan::create($data);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['pengajuanKredit.motor', 'pengajuanKredit.kredit']);
        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'password'       => 'nullable|string|min:6',
            'no_telp'        => 'nullable|string|max:15',
            'alamat_1'       => 'nullable|string|max:255',
            'kota_1'         => 'nullable|string|max:255',
            'provinsi_1'     => 'nullable|string|max:255',
            'kodepos_1'      => 'nullable|string|max:10',
            'alamat_2'       => 'nullable|string|max:255',
            'kota_2'         => 'nullable|string|max:255',
            'provinsi_2'     => 'nullable|string|max:255',
            'kodepos_2'      => 'nullable|string|max:10',
            'alamat_3'       => 'nullable|string|max:255',
            'kota_3'         => 'nullable|string|max:255',
            'provinsi_3'     => 'nullable|string|max:255',
            'kodepos_3'      => 'nullable|string|max:10',
            'foto'           => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($pelanggan->foto) {
                Storage::disk('public')->delete($pelanggan->foto);
            }
            $data['foto'] = $request->file('foto')->store('pelanggan', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        } else {
            unset($data['password']);
        }

        $pelanggan->update($data);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->foto) {
            Storage::disk('public')->delete($pelanggan->foto);
        }
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
