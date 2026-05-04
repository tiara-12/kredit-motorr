@extends('layouts.app')
@section('title', 'Kredit')
@section('page-title', 'Kredit')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1 max-w-4xl">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                        placeholder="Cari nama pelanggan...">
                </div>
                <div class="w-full sm:w-64">
                    <x-select name="status" :options="[
                        ['id' => '', 'nama' => 'Semua Status'],
                        ['id' => 'dicicil', 'nama' => 'Dicicil'],
                        ['id' => 'macet', 'nama' => 'Macet'],
                        ['id' => 'lunas', 'nama' => 'Lunas'],
                    ]" :selected="request('status')" placeholder="Semua Status" />
                </div>
                <x-button type="submit" variant="primary" class="px-8">
                    Filter
                </x-button>
            </form>
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Pelanggan</th>
                            <th scope="col" class="px-6 py-4">Motor</th>
                            <th scope="col" class="px-6 py-4">Periode</th>
                            <th scope="col" class="px-6 py-4 text-right">Sisa Kredit</th>
                            <th scope="col" class="px-6 py-4 text-center">Status</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($kredits as $k)
                            @php
                                $variants = [
                                    'dicicil' => 'primary',
                                    'macet' => 'danger',
                                    'lunas' => 'success',
                                ];
                                $variant = $variants[$k->status_kredit] ?? 'default';
                            @endphp
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900 ">
                                        {{ $k->pengajuan->pelanggan->nama_pelanggan ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $k->pengajuan->pelanggan->no_telp ?? '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 font-medium">
                                        {{ $k->pengajuan->motor->nama_motor ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-xs text-gray-600 ">
                                        {{ $k->tanggal_mulai?->format('d M Y') }} -
                                        {{ $k->tanggal_selesai?->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <span
                                        class="font-bold {{ $k->status_kredit === 'macet' ? 'text-red-600' : 'text-gray-900 ' }}">
                                        Rp {{ number_format($k->sisa_kredit, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <x-badge :variant="$variant" size="sm">
                                        {{ ucfirst($k->status_kredit) }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.kredit.show', $k) }}"
                                        class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-rp-steel/5 rounded-lg transition-colors inline-block">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <i data-lucide="credit-card" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500">Belum ada data kredit aktif</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        @if ($kredits->hasPages())
            <div class="mt-4">
                {{ $kredits->links() }}
            </div>
        @endif
    </div>
@endsection
