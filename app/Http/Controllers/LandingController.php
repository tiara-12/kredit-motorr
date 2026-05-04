<?php

namespace App\Http\Controllers;

use App\Models\JenisMotor;
use App\Models\Motor;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $motors      = Motor::with('jenisMotor')->where('stok', '>', 0)->latest()->take(6)->get();
        $jenisMotors = JenisMotor::withCount('motor')->get();

        return view('landing.index', compact('motors', 'jenisMotors'));
    }

    public function motorDetail(Motor $motor)
    {
        $motor->load('jenisMotor');
        $related = Motor::where('id_jenis', $motor->id_jenis)
            ->where('id', '!=', $motor->id)
            ->where('stok', '>', 0)
            ->take(4)->get();

        if ($related->count() < 4) {
            $excludeIds = $related->pluck('id')->push($motor->id)->toArray();
            $more = Motor::whereNotIn('id', $excludeIds)
                ->where('stok', '>', 0)
                ->inRandomOrder()
                ->take(4 - $related->count())
                ->get();
            $related = $related->merge($more);
        }

        return view('landing.motor_detail', compact('motor', 'related'));
    }

    public function catalog(?Request $request = null)
    {
        $query = Motor::with('jenisMotor')->where('stok', '>', 0);

        if (request()->filled('jenis')) {
            $jenis = (array) request('jenis');
            $query->whereIn('id_jenis', $jenis);
        }
        if (request()->filled('search')) {
            $query->where('nama_motor', 'like', '%' . request('search') . '%');
        }

        $motors      = $query->latest()->paginate(12)->withQueryString();
        $jenisMotors = JenisMotor::all();

        return view('landing.catalog', compact('motors', 'jenisMotors'));
    }
}
