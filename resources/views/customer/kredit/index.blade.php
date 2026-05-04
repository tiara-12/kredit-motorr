@extends('layouts.customer')
@section('title', 'Cicilan Saya')
@section('page-title', 'Cicilan Saya')

@section('content')
    <div class="space-y-6 animate-fade-in-up">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-rp-navy">Kredit Saya</h2>
        </div>

        <div class="flex items-center gap-1 p-1 bg-gray-100 rounded-xl w-fit">
            <a href="{{ route('customer.kredit.index', ['tab' => 'aktif']) }}" 
                class="px-6 py-2 text-xs font-bold rounded-lg transition-all {{ request('tab', 'aktif') === 'aktif' ? 'bg-white text-rp-navy shadow-sm' : 'text-gray-500 hover:text-rp-navy' }}">
                Aktif
            </a>
            <a href="{{ route('customer.kredit.index', ['tab' => 'selesai']) }}" 
                class="px-6 py-2 text-xs font-bold rounded-lg transition-all {{ request('tab') === 'selesai' ? 'bg-white text-rp-navy shadow-sm' : 'text-gray-500 hover:text-rp-navy' }}">
                Selesai
            </a>
        </div>

        <x-card padding="0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-400 bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 font-bold">Motor</th>
                            @if (request('tab') === 'selesai')
                                <th class="px-6 py-4 font-bold">Total Harga</th>
                            @else
                                <th class="px-6 py-4 font-bold">Sisa Kredit</th>
                                <th class="px-6 py-4 font-bold">Cicilan / Bln</th>
                            @endif
                            <th class="px-6 py-4 font-bold">Tenor</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kredits as $k)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($k->pengajuan->motor && $k->pengajuan->motor->foto_1)
                                            <div class="relative w-12 h-10 group cursor-pointer"
                                                onclick="openImagePreview('{{ Storage::url($k->pengajuan->motor->foto_1) }}')">
                                                <img src="{{ Storage::url($k->pengajuan->motor->foto_1) }}"
                                                    class="previewable w-full h-full object-cover rounded-lg transition-all"
                                                    data-label="{{ $k->pengajuan->motor->nama_motor }}" />
                                                <div
                                                    class="absolute inset-0 bg-rp-navy/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">
                                                    <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div
                                                class="w-12 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                                <i data-lucide="bike" class="w-5 h-5"></i>
                                            </div>
                                        @endif
                                        <span
                                            class="font-bold text-gray-900">{{ $k->pengajuan->motor->nama_motor ?? '-' }}</span>
                                    </div>
                                </td>
                                @if (request('tab') === 'selesai')
                                    <td class="px-6 py-4 font-bold text-emerald-600">Rp
                                        {{ number_format($k->pengajuan->harga_kredit, 0, ',', '.') }}</td>
                                @else
                                    <td class="px-6 py-4 font-bold text-rp-navy">Rp
                                        {{ number_format($k->sisa_kredit, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">Rp
                                        {{ number_format($k->pengajuan->jenisCicilan->cicilan_per_bulan, 0, ',', '.') }}</td>
                                @endif
                                <td class="px-6 py-4">{{ $k->pengajuan->jenisCicilan->lama_cicilan }} Bulan</td>
                                <td class="px-6 py-4">
                                    @php
                                        $variant = match ($k->status_kredit) {
                                            'dicicil' => 'primary',
                                            'macet' => 'danger',
                                            'lunas' => 'success',
                                            default => 'navy',
                                        };
                                    @endphp
                                    <x-badge :variant="$variant" size="xs"
                                        class="capitalize">{{ $k->status_kredit }}</x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-button href="{{ route('customer.kredit.show', $k) }}" variant="navy"
                                        size="xs" tag="a">
                                        {{ $k->status_kredit === 'lunas' ? 'Lihat Detail' : 'Detail & Bayar' }}
                                    </x-button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <i data-lucide="credit-card" class="w-12 h-12 text-gray-200 mx-auto mb-3"></i>
                                    <p class="text-gray-500">Anda belum memiliki data kredit {{ request('tab', 'aktif') === 'aktif' ? 'aktif' : 'yang sudah selesai' }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection
