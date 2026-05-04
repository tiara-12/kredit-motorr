<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $pelanggan = Auth::guard('customer')->user();
        return view('customer.profile', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $pelanggan = Auth::guard('customer')->user();

        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telp'        => 'nullable|string|max:15',
            'alamat_1'       => 'nullable|string|max:255',
            'kota_1'         => 'nullable|string|max:255',
            'provinsi_1'     => 'nullable|string|max:255',
            'password'       => 'nullable|string|min:6|confirmed',
            'foto'           => 'nullable|image|max:2048',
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

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
