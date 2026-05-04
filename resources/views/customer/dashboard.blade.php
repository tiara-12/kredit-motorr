@extends('layouts.customer')
@section('title', 'Beranda')
@section('page-title', 'Dashboard')

@section('content')
    <div class="space-y-6 animate-fade-in-up">
        {{-- Stat cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $cards = [
                    ['Total Pengajuan', $stats['total_pengajuan'], 'file-text'],
                    ['Kredit Aktif', $stats['kredit_aktif'], 'activity'],
                    ['Total Bayar', $stats['total_angsuran'] . ' Kali', 'check-circle'],
                ];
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
                            <h3 class="text-2xl font-bold text-gray-900 leading-none tracking-tight">{{ $card[1] }}</h3>
                        </div>
                    </div>
                </x-card>
            @endforeach

            {{-- Profile Shortcut Card --}}
            <a href="{{ route('customer.profile') }}" class="block">
                <x-card padding="5" class="transition-all hover:shadow-md group bg-rp-steel/5 border-rp-steel/20">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-11 h-11 bg-white text-rp-navy rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-rp-navy group-hover:text-white transition-all duration-300 shadow-sm border border-rp-steel/10">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-rp-steel/70 font-bold text-gray-700 mb-1.5 leading-none">
                                Akun Saya</p>
                            <h3 class="text-base font-bold text-gray-900 leading-none tracking-tight">Update Profil</h3>
                        </div>
                    </div>
                </x-card>
            </a>
        </div>

        {{-- Outstanding banner --}}
        @if ($stats['sisa_tagihan'] > 0)
            <div class="p-8 bg-rp-navy rounded-3xl shadow-2xl flex items-center justify-between overflow-hidden relative">
                <div class="relative z-10">
                    <p class="text-xs font-semibold text-white/50 font-bold text-gray-700 mb-1">Total Sisa Tagihan Kredit
                    </p>
                    <h2 class="text-4xl font-extrabold text-white">Rp
                        {{ number_format($stats['sisa_tagihan'], 0, ',', '.') }}</h2>
                    <p class="text-xs text-white/40 mt-2">Segera lakukan pembayaran untuk menjaga kelancaran kredit Anda</p>
                </div>
                <div
                    class="relative z-10 p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10 transition-transform duration-500">
                    <i data-lucide="wallet" class="w-8 h-8 text-white/70"></i>
                </div>
                <div
                    class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-3xl transition-all duration-500">
                </div>
            </div>
        @else
            <div
                class="p-8 bg-rp-navy rounded-3xl shadow-2xl flex items-center justify-between overflow-hidden relative">
                <div class="relative z-10">
                    <p class="text-xs font-semibold text-white/50 font-bold text-gray-700 mb-1">Status Kredit</p>
                    <h2 class="text-3xl font-extrabold text-white">Semua Tagihan Lunas</h2>
                    <p class="text-xs text-white/70 mt-2">Terima kasih telah menjadi pelanggan setia RidePay!</p>
                </div>
                <div
                    class="relative z-10 p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10 transition-transform duration-500">
                    <i data-lucide="check-circle" class="w-8 h-8 text-white/70"></i>
                </div>
                <div
                    class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-3xl transition-all duration-500">
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Pengajuan terbaru --}}
            <x-card padding="0">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 ">
                    <h3 class="flex items-center gap-2 text-base font-bold text-gray-900 ">
                        <i data-lucide="file-text" class="w-5 h-5 text-rp-steel"></i>
                        Status Pengajuan
                    </h3>
                    <a href="{{ route('customer.pengajuan.index') }}"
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
                        <div class="flex items-center justify-between px-6 py-4">
                            <div class="flex items-center gap-4">
                                @if ($p->motor && $p->motor->foto_1)
                                    <div class="relative w-12 h-10 group cursor-pointer"
                                        onclick="openImagePreview('{{ Storage::url($p->motor->foto_1) }}')">
                                        <img src="{{ Storage::url($p->motor->foto_1) }}"
                                            class="previewable w-full h-full object-cover rounded-lg transition-all"
                                            data-label="{{ $p->motor->nama_motor }}" />
                                        <div
                                            class="absolute inset-0 bg-rp-navy/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">
                                            <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-12 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400">
                                        <i data-lucide="bike" class="w-5 h-5"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-gray-900 ">{{ $p->motor->nama_motor ?? '-' }}</p>
                                    <p class="text-xs text-gray-400">{{ $p->tanggal_pengajuan?->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <x-badge :variant="$variant" size="xs">
                                    {{ $label }}
                                </x-badge>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i data-lucide="inbox" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                            <p class="text-sm text-gray-500">Belum ada riwayat pengajuan</p>
                        </div>
                    @endforelse
                </div>
            </x-card>

            {{-- Cicilan terbaru --}}
            <x-card padding="0">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 ">
                    <h3 class="flex items-center gap-2 text-base font-bold text-gray-900 ">
                        <i data-lucide="history" class="w-5 h-5 text-rp-steel"></i>
                        Riwayat Cicilan
                    </h3>
                    <a href="{{ route('customer.kredit.index') }}"
                        class="text-sm font-semibold text-rp-navy hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-gray-100 ">
                    @forelse($cicilanTerbaru as $c)
                        <div class="flex items-center justify-between px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500">
                                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900 ">Angsuran Ke-{{ $c->angsuran_ke }}</p>
                                    <p class="text-xs text-gray-400">{{ $c->tanggal_bayar?->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-emerald-600">Rp
                                    {{ number_format($c->total_bayar, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-400 tracking-tighter">Berhasil</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i data-lucide="clock" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                            <p class="text-sm text-gray-500">Belum ada pembayaran cicilan</p>
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
