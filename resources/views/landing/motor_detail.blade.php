@extends('layouts.landing')
@section('title', $motor->nama_motor . ' — RidePay')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="max-w-screen-xl mx-auto px-4">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-3 text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
                <a href="{{ route('landing') }}" class="hover:text-rp-navy transition-colors">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-gray-300"></i>
                <a href="{{ route('catalog') }}" class="hover:text-rp-navy transition-colors">Katalog</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-gray-300"></i>
                <span class="text-gray-900 font-bold">{{ $motor->nama_motor }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                {{-- Gallery Section --}}
                <div class="space-y-4">
                    <div
                        class="bg-white rounded-[40px] border border-gray-100 overflow-hidden aspect-[4/3] flex items-center justify-center shadow-xl shadow-gray-200/50 ">
                        @if ($motor->foto_1)
                            <img id="main-photo" src="{{ Storage::url($motor->foto_1) }}"
                                class="w-full h-full object-cover transition-transform duration-700"
                                alt="{{ $motor->nama_motor }}" />
                        @else
                            <div class="text-gray-200 ">
                                <i data-lucide="bike" class="w-24 h-24"></i>
                            </div>
                        @endif
                    </div>

                    @if ($motor->foto_1 || $motor->foto_2 || $motor->foto_3)
                        <div class="grid grid-cols-3 gap-4">
                            @foreach (['foto_1', 'foto_2', 'foto_3'] as $foto)
                                @if ($motor->$foto)
                                    <button
                                        onclick="document.getElementById('main-photo').src='{{ Storage::url($motor->$foto) }}'"
                                        class="aspect-video bg-white rounded-2xl border border-gray-100 overflow-hidden hover:border-rp-steel transition-all group">
                                        <img src="{{ Storage::url($motor->$foto) }}"
                                            class="w-full h-full object-cover transition-transform duration-500" />
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Product Info Section --}}
                <div class="flex flex-col space-y-8">
                    <div>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rp-steel/10 text-rp-steel font-bold text-gray-700 mb-4">
                            {{ str_replace('_', ' ', $motor->jenisMotor->jenis ?? 'Motor') }}
                        </span>
                        <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-gray-900 leading-tight">
                            {{ $motor->nama_motor }}</h1>
                        <div class="flex items-baseline gap-2 mt-4">
                            <span class="text-sm font-bold text-gray-700">Harga OTR</span>
                            <p class="text-4xl font-extrabold text-rp-navy ">
                                Rp {{ number_format($motor->harga_jual, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Specs Grid --}}
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ([['Warna', $motor->warna ?? '-', 'palette', 'text-indigo-600 bg-indigo-50'], ['Mesin', ($motor->kapasitas_mesin ?? '-') . ' CC', 'zap', 'text-amber-600 bg-amber-50'], ['Tahun', $motor->tahun_produksi ?? '-', 'calendar', 'text-emerald-600 bg-emerald-50'], ['Stok', $motor->stok . ' Unit', 'package', 'text-rose-600 bg-rose-50']] as [$k, $v, $icon, $colors])
                            <div class="bg-white border border-gray-100 rounded-3xl p-4 flex items-center gap-4">
                                <div
                                    class="w-12 h-12 {{ $colors }} rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-700">
                                        {{ $k }}</p>
                                    <p class="text-sm font-bold text-gray-900 ">{{ $v }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($motor->deskripsi_motor)
                        <div class="p-6 bg-white border border-gray-100 rounded-3xl">
                            <h3 class="text-xs font-bold text-gray-900 font-bold text-gray-700 mb-3">Deskripsi</h3>
                            <p class="text-sm text-gray-600 leading-relaxed italic">"{{ $motor->deskripsi_motor }}"</p>
                        </div>
                    @endif

                    {{-- Calculator Quick View --}}
                    <div
                        class="bg-gradient-to-br from-rp-navy to-gray-900 rounded-[32px] p-8 text-white shadow-xl shadow-rp-navy/20 ">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                <i data-lucide="calculator" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-lg font-bold text-white">Simulasi Angsuran</h3>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            @php
                                $cicilanOptions = [['12 Bln', 8.5], ['24 Bln', 12.0], ['36 Bln', 15.0]];
                            @endphp
                            @foreach ($cicilanOptions as [$label, $margin])
                                @php
                                    $dp = $motor->harga_jual * 0.2;
                                    $pokok = $motor->harga_jual - $dp;
                                    $tenor = (int) $label;
                                    $total = $pokok * (1 + $margin / 100);
                                    $cicBulan = $total / $tenor;
                                @endphp
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 text-center">
                                    <p class="text-xs font-bold text-gray-300 font-bold text-gray-700 mb-1">
                                        {{ $label }}</p>
                                    <p class="text-base font-extrabold">
                                        Rp {{ number_format($cicBulan / 1000, 0) }}rb
                                    </p>
                                    <p class="text-xs opacity-60">/ bulan</p>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-4 text-center opacity-70 italic">
                            *Simulasi DP 20%. Harga final akan dihitung saat pengajuan dokumen.
                        </p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth('customer')
                            <a href="{{ route('customer.pengajuan.create', ['id_motor' => $motor->id]) }}"
                                class="flex-1 inline-flex items-center justify-center px-8 py-4 text-base font-extrabold text-white bg-rp-navy hover:bg-rp-navy/90 rounded-2xl transition-all shadow-lg shadow-rp-navy/20">
                                <i data-lucide="file-text" class="w-5 h-5 me-2"></i> Ajukan Kredit Sekarang
                            </a>
                        @else
                            <a href="{{ route('customer.login') }}"
                                class="flex-1 inline-flex items-center justify-center px-8 py-4 text-base font-extrabold text-white bg-rp-navy hover:bg-rp-navy/90 rounded-2xl transition-all shadow-lg shadow-rp-navy/20">
                                <i data-lucide="file-text" class="w-5 h-5 me-2"></i> Ajukan Kredit Sekarang
                            </a>
                        @endauth
                        <a href="https://wa.me/6281234567890?text=Halo, saya tertarik kredit {{ urlencode($motor->nama_motor) }}"
                            target="_blank"
                            class="inline-flex items-center justify-center px-6 py-4 bg-emerald-500 hover:bg-emerald-600 text-white rounded-2xl transition-all shadow-lg shadow-emerald-500/20">
                            <i data-lucide="message-circle" class="w-6 h-6"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Related Products --}}
            @if ($related->count())
                <div class="mt-24">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-outfit font-extrabold text-gray-900 ">Motor Serupa Lainnya</h2>
                        <a href="{{ route('catalog') }}" class="text-sm font-bold text-rp-navy hover:underline">Lihat
                            Semua</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($related as $r)
                            <div
                                class="group bg-white border border-gray-100 rounded-3xl overflow-hidden hover:shadow-2xl transition-all duration-500">
                                <div class="relative aspect-[4/3] overflow-hidden">
                                    @if ($r->foto_1)
                                        <img src="{{ Storage::url($r->foto_1) }}"
                                            class="w-full h-full object-cover transition-transform duration-700"
                                            alt="{{ $r->nama_motor }}" />
                                    @else
                                        <div
                                            class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300">
                                            <i data-lucide="bike" class="w-12 h-12"></i>
                                        </div>
                                    @endif
                                    <div class="absolute top-4 left-4">
                                        <span
                                            class="bg-rp-navy text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                            {{ str_replace('_', ' ', $r->jenisMotor->jenis ?? 'Motor') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3
                                        class="text-base font-bold text-gray-900 mb-1 group-hover:text-rp-navy transition-colors">
                                        {{ $r->nama_motor }}</h3>
                                    <p class="text-xs text-gray-500 mb-6 flex items-center gap-2">
                                        <i data-lucide="zap" class="w-3 h-3 text-rp-steel"></i>
                                        {{ $r->kapasitas_mesin }} · {{ $r->tahun_produksi }} · {{ $r->warna }}
                                    </p>
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 ">
                                        <div>
                                            <p class="text-xs font-bold text-gray-700">Harga OTR</p>
                                            <p class="text-base font-extrabold text-rp-navy ">Rp
                                                {{ number_format($r->harga_jual, 0, ',', '.') }}</p>
                                        </div>
                                        <a href="{{ route('motor.detail', $r) }}"
                                            class="w-10 h-10 bg-gray-100 text-gray-900 rounded-xl flex items-center justify-center group-hover:bg-rp-navy group-hover:text-white transition-all">
                                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
