<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:pelanggan',
            'password'       => 'required|string|min:6|confirmed',
            'no_telp'        => 'nullable|string|max:15',
        ]);

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email'          => $request->email,
            'password'       => $request->password,
            'no_telp'        => $request->no_telp,
        ]);

        Auth::guard('customer')->login($pelanggan);

        return redirect()->route('customer.dashboard');
    }
}
