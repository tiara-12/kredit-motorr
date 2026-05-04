@extends('layouts.landing')
@section('title', 'Katalog Motor | RidePay')

@section('content')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <h1 class="text-3xl md:text-4xl font-outfit font-extrabold text-gray-900 ">Katalog Motor</h1>
                    <p class="text-sm text-gray-500 mt-2">Menampilkan {{ $motors->total() }} unit motor tersedia</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                {{-- Sidebar Filter --}}
                <aside class="lg:col-span-1 sticky top-24">
                    <div class="p-6 bg-white border border-gray-100 rounded-3xl shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900 font-bold text-gray-700 mb-6 flex items-center gap-2">
                            <i data-lucide="filter" class="w-4 h-4 text-rp-navy"></i> Filter Pencarian
                        </h3>
                        <form method="GET" class="space-y-6">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-400 ">Nama Motor</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                                    </div>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full ps-10 p-2.5 "
                                        placeholder="Cari model...">
                                </div>
                            </div>

                            <div>
                                <label class="block mb-3 text-xs font-bold text-gray-400 ">Jenis Motor</label>
                                <div class="space-y-3">

                                    @foreach ($jenisMotors as $j)
                                        @php
                                            $isChecked = in_array($j->id, (array) request('jenis', []));
                                        @endphp
                                        <label class="flex items-center group cursor-pointer">
                                            <input type="checkbox" name="jenis[]" value="{{ $j->id }}"
                                                {{ $isChecked ? 'checked' : '' }}
                                                class="w-4 h-4 text-rp-steel bg-gray-100 border-gray-300 focus:ring-0 focus:outline-none rounded">
                                            <span
                                                class="ms-3 text-sm font-medium text-gray-600 group-hover:text-rp-steel transition-colors flex-1">{{ ucfirst(str_replace('_', ' ', $j->jenis)) }}</span>
                                            <span
                                                class="text-xs font-bold bg-gray-100 px-2 py-0.5 rounded text-gray-400">{{ $j->motor_count }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full text-white bg-rp-navy hover:bg-rp-navy/90 focus:ring-4 focus:outline-none focus:ring-rp-navy/50 font-bold rounded-xl text-sm px-5 py-3 text-center transition-all shadow-lg shadow-rp-navy/20">
                                Terapkan Filter
                            </button>
                            @if (request()->filled('jenis') || request()->filled('search'))
                                <a href="{{ route('catalog') }}"
                                    class="block text-center w-full text-sm font-semibold text-gray-500 hover:text-gray-900 mt-2">
                                    Reset Filter
                                </a>
                            @endif
                        </form>
                    </div>
                </aside>

                {{-- Product Grid --}}
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse($motors as $m)
                            <div
                                class="group bg-white border border-gray-100 rounded-3xl overflow-hidden hover:shadow-2xl transition-all duration-500">
                                <div class="relative aspect-[4/3] overflow-hidden">
                                    @if ($m->foto_1)
                                        <img src="{{ Storage::url($m->foto_1) }}"
                                            class="w-full h-full object-cover transition-transform duration-700"
                                            alt="{{ $m->nama_motor }}" />
                                    @else
                                        <div
                                            class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300">
                                            <i data-lucide="bike" class="w-12 h-12"></i>
                                        </div>
                                    @endif
                                    <div class="absolute top-4 left-4">
                                        <span
                                            class="bg-rp-navy text-white text-xs font-bold px-3 py-1 rounded-full font-bold text-gray-700 shadow-lg">
                                            {{ str_replace('_', ' ', $m->jenisMotor->jenis ?? 'Motor') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3
                                        class="text-lg font-bold text-gray-900 mb-1 group-hover:text-rp-navy transition-colors">
                                        {{ $m->nama_motor }}</h3>
                                    <p class="text-xs text-gray-500 mb-6 flex items-center gap-2">
                                        <i data-lucide="zap" class="w-3 h-3 text-rp-steel"></i>
                                        {{ $m->kapasitas_mesin }} · {{ $m->tahun_produksi }} · {{ $m->warna }}
                                    </p>
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 ">
                                        <div>
                                            <p class="text-xs font-bold text-gray-700">Harga
                                                OTR</p>
                                            <p class="text-lg font-extrabold text-rp-navy ">Rp
                                                {{ number_format($m->harga_jual, 0, ',', '.') }}</p>
                                        </div>
                                        <a href="{{ route('motor.detail', $m) }}"
                                            class="w-10 h-10 bg-gray-100 text-gray-900 rounded-xl flex items-center justify-center group-hover:bg-rp-navy group-hover:text-white transition-all">
                                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full py-20 text-center bg-white border border-dashed border-gray-200 rounded-[40px]">
                                <i data-lucide="search-x" class="w-16 h-16 mx-auto mb-4 text-gray-200 "></i>
                                <p class="text-lg font-bold text-gray-900 ">Motor Tidak Ditemukan</p>
                                <p class="text-gray-500 mt-1">Coba gunakan kata kunci lain atau reset filter.</p>
                                <a href="{{ route('catalog') }}"
                                    class="inline-block mt-6 text-rp-navy font-bold hover:underline">Reset Semua Filter</a>
                            </div>
                        @endforelse
                    </div>

                    @if ($motors->hasPages())
                        <div class="mt-12">
                            {{ $motors->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
