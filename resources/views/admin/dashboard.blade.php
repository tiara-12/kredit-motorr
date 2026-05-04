@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')


@section('content')
    <div class="space-y-6">
        {{-- Stat cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            @php
                $user = auth()->user();
                if ($user->isKurir()) {
                    $cards = [
                        ['Total Tugas', $stats['total_tugas'], 'truck'],
                        ['Sedang Dikirim', $stats['sedang_dikirim'], 'package'],
                        ['Sudah Tiba', $stats['sudah_tiba'], 'check-circle'],
                    ];
                } else {
                    $cards = [
                        ['Total Pelanggan', $stats['total_pelanggan'], 'users'],
                        ['Total Motor', $stats['total_motor'], 'bike'],
                        ['Pengajuan Baru', $stats['pengajuan_baru'], 'file-text'],
                        ['Kredit Aktif', $stats['kredit_aktif'], 'activity'],
                        ['Kredit Macet', $stats['kredit_macet'], 'alert-triangle'],
                        ['Kredit Lunas', $stats['kredit_lunas'], 'check-circle'],
                    ];
                }
            @endphp

            @foreach ($cards as $card)
                <x-card padding="5" class="transition-all hover:shadow-md group">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-11 h-11 bg-rp-steel/5 text-rp-steel rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-rp-navy group-hover:text-white transition-all duration-300">
                            <i data-lucide="{{ $card[2] }}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700 mb-1.5 leading-none">{{ $card[0] }}</p>
                            <h3 class="text-2xl font-bold text-gray-900 leading-none tracking-tight">
                                {{ number_format($card[1]) }}</h3>
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>

        @if(!$user->isKurir() && !$user->isMarketing())
        {{-- Outstanding banner --}}
        <div class="p-8 bg-rp-navy rounded-3xl shadow-2xl flex items-center justify-between overflow-hidden relative mb-8">
            <div class="relative z-10">
                <p class="text-xs font-semibold text-white/50 uppercase tracking-widest mb-1">Total Outstanding Kredit</p>
                <h2 class="text-4xl font-extrabold text-white">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h2>
                <p class="text-xs text-white/40 mt-2">Seluruh sisa kredit aktif yang belum dilunasi</p>
            </div>
            <div
                class="relative z-10 p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10 transition-transform duration-500">
                <i data-lucide="trending-up" class="w-8 h-8 text-white/70"></i>
            </div>
            {{-- Decorative circles --}}
            <div
                class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-3xl transition-all duration-500">
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @if($user->isKurir())
                {{-- Tugas Pengiriman Terbaru --}}
                <div class="lg:col-span-2">
                    <x-card padding="0">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                            <h3 class="flex items-center gap-2 text-base font-bold text-gray-900">
                                <i data-lucide="truck" class="w-5 h-5 text-rp-steel"></i>
                                Tugas Pengiriman Terbaru
                            </h3>
                            <a href="{{ route('admin.pengiriman.index') }}" class="text-sm font-semibold text-rp-navy hover:underline">Lihat semua tugas</a>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse($pengirimanSaya as $ps)
                                <a href="{{ route('admin.pengiriman.show', $ps) }}" class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center">
                                            <i data-lucide="package" class="w-5 h-5 text-gray-400"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">{{ $ps->kredit->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</p>
                                            <p class="text-xs text-gray-500">{{ $ps->no_invoice }} — {{ $ps->kredit->pengajuan->motor->nama_motor ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <x-badge :variant="$ps->status_kirim === 'tiba' ? 'success' : 'primary'" size="xs">
                                            {{ $ps->status_kirim === 'tiba' ? 'Sudah Tiba' : 'Sedang Dikirim' }}
                                        </x-badge>
                                        <p class="text-xs text-gray-400 mt-1">{{ $ps->tanggal_kirim?->format('d M Y') }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-12">
                                    <i data-lucide="inbox" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                                    <p class="text-sm text-gray-500">Belum ada tugas pengiriman</p>
                                </div>
                            @endforelse
                        </div>
                    </x-card>
                </div>
            @else
                {{-- Pengajuan terbaru --}}
                <x-card padding="0">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 ">
                        <h3 class="flex items-center gap-2 text-base font-bold text-gray-900 ">
                            <i data-lucide="file-text" class="w-5 h-5 text-rp-steel"></i>
                            Pengajuan Terbaru
                        </h3>
                        <a href="{{ route('admin.pengajuan.index') }}"
                            class="text-sm font-semibold text-rp-navy hover:underline">Lihat semua</a>
                    </div>
                    <div class="divide-y divide-gray-100 ">
                        @forelse($pengajuanTerbaru as $p)
                            @php
                                $variant = match ($p->status_pengajuan) {
                                    'menunggu_konfirmasi' => 'warning',
                                    'diproses' => 'primary',
                                    'diterima' => 'success',
                                    'dibatalkan_pembeli' => 'navy',
                                    'dibatalkan_penjual' => 'danger',
                                    'bermasalah' => 'warning',
                                    default => 'navy',
                                };
                                $label =
                                    \App\Models\PengajuanKredit::statusLabel()[$p->status_pengajuan] ??
                                    $p->status_pengajuan;
                            @endphp
                            <a href="{{ route('admin.pengajuan.show', $p) }}"
                                class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <x-avatar :name="$p->pelanggan->nama_pelanggan ?? '?'" size="sm" />
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 ">{{ $p->pelanggan->nama_pelanggan ?? '-' }}
                                        </p>
                                        <p class="text-xs text-gray-500 ">{{ $p->motor->nama_motor ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <x-badge :variant="$variant" size="xs">
                                        {{ $label }}
                                    </x-badge>
                                    <p class="text-xs text-gray-400 mt-1">{{ $p->tanggal_pengajuan?->format('d M Y') }}</p>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-12">
                                <i data-lucide="inbox" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                                <p class="text-sm text-gray-500">Belum ada pengajuan baru</p>
                            </div>
                        @endforelse
                    </div>
                </x-card>

                {{-- Kredit macet --}}
                <x-card padding="0">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 ">
                        <h3 class="flex items-center gap-2 text-base font-bold text-gray-900 ">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500"></i>
                            Kredit Macet
                        </h3>
                        <a href="{{ route('admin.kredit.index', ['status' => 'macet']) }}"
                            class="text-sm font-semibold text-red-600 hover:underline">Lihat semua</a>
                    </div>
                    <div class="divide-y divide-gray-100 ">
                        @forelse($kreditMacet as $k)
                            <a href="{{ route('admin.kredit.show', $k) }}"
                                class="flex items-center justify-between px-6 py-4 hover:bg-red-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <x-avatar :name="$k->pengajuan->pelanggan->nama_pelanggan ?? '?'" size="sm" />
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 ">
                                            {{ $k->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</p>
                                        <p class="text-xs text-gray-500 ">{{ $k->pengajuan->motor->nama_motor ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-red-600">Rp
                                        {{ number_format($k->sisa_kredit, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Sisa Kredit</p>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-12">
                                <i data-lucide="check-circle" class="w-10 h-10 text-emerald-400 mx-auto mb-3"></i>
                                <p class="text-sm text-gray-500">Bagus, tidak ada kredit macet</p>
                            </div>
                        @endforelse
                    </div>
                </x-card>
            @endif
        </div>
    </div>
@endsection
