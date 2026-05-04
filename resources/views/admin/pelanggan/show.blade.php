@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('content')
    <div class="w-full space-y-6 animate-fade-in-up">

        <div class="w-full space-y-6 animate-fade-in-up">
            <div class="flex gap-3">
                <x-button href="{{ route('admin.pelanggan.index') }}" variant="secondary" icon="arrow-left" tag="a">
                    Kembali
                </x-button>
                <x-button href="{{ route('admin.pelanggan.edit', $pelanggan) }}" icon="pencil" tag="a">
                    Edit Data Pelanggan
                </x-button>
            </div>

            {{-- Profile Header Card --}}
            <x-card padding="8">
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8 text-center md:text-left">
                    <x-avatar :name="$pelanggan->nama_pelanggan" :src="$pelanggan->foto ? Storage::url($pelanggan->foto) : null" size="xl" previewable="true" />

                    <div class="flex-1 space-y-4">
                        <div>
                            <h2 class="text-3xl font-outfit font-extrabold text-gray-900 ">{{ $pelanggan->nama_pelanggan }}
                            </h2>
                            <div
                                class="flex flex-wrap justify-center md:justify-start gap-4 mt-2 text-sm text-gray-500 font-medium">
                                @if ($pelanggan->email)
                                    <span class="flex items-center gap-1.5"><i data-lucide="mail"
                                            class="w-4 h-4 text-rp-navy"></i> {{ $pelanggan->email }}</span>
                                @endif
                                @if ($pelanggan->no_telp)
                                    <span class="flex items-center gap-1.5"><i data-lucide="phone"
                                            class="w-4 h-4 text-rp-navy"></i> {{ $pelanggan->no_telp }}</span>
                                @endif
                                @if ($pelanggan->kata_kunci)
                                    <span class="flex items-center gap-1.5"><i data-lucide="key"
                                            class="w-4 h-4 text-amber-500"></i> PIN: {{ $pelanggan->kata_kunci }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-8 pt-4 mt-2 border-t border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rp-navy/5 flex items-center justify-center text-rp-navy">
                                    <i data-lucide="file-text" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Pengajuan</p>
                                    <p class="text-xl font-black text-gray-900 leading-none mt-1">{{ $pelanggan->pengajuanKredit->count() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Disetujui</p>
                                    <p class="text-xl font-black text-emerald-600 leading-none mt-1">{{ $pelanggan->pengajuanKredit->where('status_pengajuan', 'diterima')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Addresses Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ([1, 2, 3] as $n)
                    @if ($pelanggan->{"alamat_$n"})
                        <x-card>
                            <div class="flex items-center gap-2 mb-4">
                                <i data-lucide="map-pin" class="w-4 h-4 text-rp-navy"></i>
                                <p class="text-xs font-bold text-gray-700">Alamat
                                    #{{ $n }}</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-800 leading-relaxed mb-2">
                                {{ $pelanggan->{"alamat_$n"} }}
                            </p>
                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 ">{{ $pelanggan->{"kota_$n"} }},
                                    {{ $pelanggan->{"provinsi_$n"} }}</p>
                                <p class="text-xs font-bold text-rp-navy ">{{ $pelanggan->{"kodepos_$n"} }}</p>
                            </div>
                        </x-card>
                    @endif
                @endforeach
            </div>

            {{-- Riwayat Pengajuan --}}
            <x-card padding="0">
                <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900 ">Riwayat Pengajuan Kredit</h3>
                    <x-badge variant="navy" size="sm">
                        {{ $pelanggan->pengajuanKredit->count() }} DATA
                    </x-badge>
                </div>
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 ">
                        <thead class="text-xs text-gray-400 bg-gray-50 ">
                            <tr>
                                <th scope="col" class="px-8 py-4">Unit Motor</th>
                                <th scope="col" class="px-6 py-4">Harga Kredit</th>
                                <th scope="col" class="px-6 py-4">Cicilan/Bulan</th>
                                <th scope="col" class="px-6 py-4">Status</th>
                                <th scope="col" class="px-6 py-4">Tanggal</th>
                                <th scope="col" class="px-8 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 ">
                            @forelse($pelanggan->pengajuanKredit as $pg)
                                @php
                                    $statusData =
                                        \App\Models\PengajuanKredit::statusColor()[$pg->status_pengajuan] ?? 'gray';
                                    $variant = match ($statusData) {
                                        'blue' => 'primary',
                                        'green' => 'success',
                                        'red' => 'danger',
                                        'yellow' => 'warning',
                                        default => 'navy',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-8 py-4 whitespace-nowrap font-bold text-gray-900 ">
                                        {{ $pg->motor->nama_motor ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        Rp {{ number_format($pg->harga_kredit, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 font-bold text-rp-navy ">
                                        Rp {{ number_format($pg->cicilan_per_bulan, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-badge :variant="$variant" size="sm">
                                            {{ \App\Models\PengajuanKredit::statusLabel()[$pg->status_pengajuan] }}
                                        </x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        {{ $pg->tanggal_pengajuan?->format('d M Y') }}
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <a href="{{ route('admin.pengajuan.show', $pg) }}"
                                            class="inline-flex items-center text-rp-navy hover:text-rp-navy/80 font-bold text-xs font-bold text-gray-700">
                                            Detail <i data-lucide="chevron-right" class="w-3 h-3 ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-12 text-center text-gray-400 italic">
                                        <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 opacity-20"></i>
                                        <p class="text-sm">Belum ada riwayat pengajuan untuk pelanggan ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

        </div>
    @endsection
