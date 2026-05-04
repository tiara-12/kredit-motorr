<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KreditController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('customer')->user();
        $tab = request('tab', 'aktif');

        $query = Kredit::with(['pengajuan.motor'])
            ->whereHas('pengajuan', function($q) use ($pelanggan) {
                $q->where('id_pelanggan', $pelanggan->id);
            });

        if ($tab === 'selesai') {
            $query->where('status_kredit', 'lunas');
        } else {
            $query->whereIn('status_kredit', ['dicicil', 'macet']);
        }

        $kredits = $query->latest()->paginate(10)->withQueryString();

        return view('customer.kredit.index', compact('kredits'));
    }

    public function show(Kredit $kredit)
    {
        if ($kredit->pengajuan->id_pelanggan !== Auth::guard('customer')->id()) {
            abort(403);
        }

        $kredit->load(['pengajuan.motor', 'pengajuan.jenisCicilan', 'angsuran', 'pengiriman']);
        $metodes = MetodePembayaran::all();
        return view('customer.kredit.show', compact('kredit', 'metodes'));
    }
}
