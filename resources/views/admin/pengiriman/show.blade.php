@extends('layouts.app')
@section('title', 'Detail Pengiriman')
@section('page-title', 'Detail Pengiriman')

@section('content')
    <div class="w-full space-y-6 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <x-button href="{{ route('admin.pengiriman.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-700 font-bold">Status:</span>
                <x-badge :variant="$pengiriman->status_kirim === 'tiba' ? 'success' : 'primary'" size="sm">
                    {{ $pengiriman->status_kirim === 'tiba' ? 'Sudah Tiba' : 'Sedang Dikirim' }}
                </x-badge>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Details --}}
            <div class="lg:col-span-2 space-y-6">
                <x-card>
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-gray-50 text-rp-navy rounded-2xl flex items-center justify-center border border-gray-100">
                            <i data-lucide="truck" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-rp-navy">{{ $pengiriman->no_invoice }}</h2>
                            <p class="text-sm text-gray-700 font-bold mt-1">Nomor Invoice Pengiriman</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach ([
                            ['Pelanggan', $pengiriman->kredit->pengajuan->pelanggan->nama_pelanggan ?? '-'], 
                            ['Motor', $pengiriman->kredit->pengajuan->motor->nama_motor ?? '-'], 
                            ['Kurir', $pengiriman->nama_kurir], 
                            ['Telepon Kurir', $pengiriman->telepon_kurir ?? '-'], 
                            ['Tanggal Kirim', $pengiriman->tanggal_kirim?->format('d M Y')], 
                            ['Tanggal Tiba', $pengiriman->tanggal_tiba?->format('d M Y') ?? '-']
                        ] as [$k, $v])
                            <x-stat :label="$k" :value="$v" />
                        @endforeach
                    </div>

                    @if ($pengiriman->keterangan)
                        <div class="mt-8 pt-6 border-t border-gray-100 ">
                            <p class="text-xs font-bold text-gray-700 mb-2">Keterangan</p>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $pengiriman->keterangan }}</p>
                        </div>
                    @endif
                </x-card>

                @if ($pengiriman->bukti_foto)
                    <x-card>
                        <p class="text-sm font-bold text-gray-700 mb-4">Bukti Foto</p>
                        <div class="overflow-hidden rounded-2xl border border-gray-100 cursor-zoom-in aspect-square max-w-[160px] bg-gray-50 flex items-center justify-center group relative" 
                             onclick="openImagePreview('{{ Storage::url($pengiriman->bukti_foto) }}')">
                            <img src="{{ Storage::url($pengiriman->bukti_foto) }}"
                                class="previewable w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-label="Bukti Pengiriman" />
                            <div class="absolute inset-0 bg-rp-navy/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-center">
                                <i data-lucide="eye" class="w-5 h-5 text-white mb-1"></i>
                                <p class="text-[10px] text-white font-bold uppercase tracking-wider">Lihat File</p>
                            </div>
                        </div>
                    </x-card>
                @endif
            </div>

            {{-- Sidebar Status --}}
            <div class="space-y-6">
                @if ($pengiriman->status_kirim !== 'tiba')
                    @if(auth()->user()->isKurir())
                        <x-card>
                            <h3 class="font-bold text-gray-900 mb-6">Konfirmasi Tiba</h3>

                            <form method="POST" action="{{ route('admin.pengiriman.update', $pengiriman) }}"
                                enctype="multipart/form-data" class="space-y-6">
                                @csrf @method('PUT')
                                
                                <input type="hidden" name="status_kirim" value="tiba">

                                <div class="relative">
                                    <label class="block mb-2 text-sm font-bold text-gray-700">Tanggal Tiba <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                            <i data-lucide="calendar" class="w-4 h-4 text-gray-500"></i>
                                        </div>
                                        <input type="text" name="tanggal_tiba" value="{{ date('Y-m-d') }}"
                                            class="rp-datepicker rp-input ps-10"
                                            placeholder="Pilih Tanggal" required>
                                    </div>
                                </div>

                                <div>
                                    <x-image-upload 
                                        id="bukti_tiba" 
                                        name="bukti_foto" 
                                        label="Unggah Bukti Serah Terima" 
                                        :required="true"
                                        :onlyImage="true"
                                    />
                                </div>

                                <x-button type="submit" class="w-full" size="lg">
                                    Konfirmasi & Selesaikan
                                </x-button>
                            </form>
                        </x-card>
                    @else
                        <x-card class="bg-gray-50 border-gray-100 shadow-none relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-4 opacity-10">
                                <i data-lucide="truck" class="w-16 h-16 text-rp-navy"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Status Unit</p>
                                @php
                                    $statusLabels = [
                                        'sedang_dikirim' => 'Sedang Dikirim',
                                        'tiba' => 'Tiba di Tujuan',
                                    ];
                                    $statusLabel = $statusLabels[$pengiriman->status_kirim] ?? $pengiriman->status_kirim;
                                @endphp
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $statusLabel }}
                                </p>
                            </div>
                            
                            <div class="mt-6 space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-rp-navy/10 flex items-center justify-center shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-rp-navy animate-pulse"></div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-rp-navy">Sedang Dalam Perjalanan</p>
                                        <p class="text-[11px] text-gray-500">Dikirim pada {{ $pengiriman->tanggal_kirim?->format('d M Y') }} oleh <strong class="text-gray-700">{{ $pengiriman->nama_kurir }}</strong></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 opacity-40">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center shrink-0">
                                        <i data-lucide="home" class="w-3.5 h-3.5 text-gray-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">Tiba di Tujuan</p>
                                        <p class="text-[11px] text-gray-500 italic">Menunggu konfirmasi kurir...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-100">
                                    <div class="w-10 h-10 bg-rp-navy text-white rounded-lg flex items-center justify-center">
                                        <i data-lucide="phone" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Hubungi Kurir</p>
                                        <p class="text-sm font-black text-rp-navy">{{ $pengiriman->telepon_kurir ?: 'Tidak ada nomor' }}</p>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @endif
                @else
                    <x-card class="bg-rp-navy border-none shadow-xl shadow-rp-navy/20">
                        <h4 class="text-xs font-bold text-white/50 uppercase tracking-widest mb-2">Status Akhir</h4>
                        <p class="text-xl font-black text-white">Unit Telah Lunas & Diterima</p>
                        <p class="text-xs text-white/70 mt-3 leading-relaxed">Pengiriman ini telah selesai divalidasi oleh kurir lapangan pada tanggal {{ $pengiriman->tanggal_tiba?->format('d M Y') }}.</p>
                    </x-card>
                @endif
            </div>
        </div>
    </div>
@endsection
