@extends('layouts.app')
@section('title', 'Pengajuan Kredit')
@section('page-title', 'Pengajuan Kredit')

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
                @php
                    $statusOptions = collect($statusLabels)
                        ->map(fn($v, $k) => ['id' => $k, 'nama' => $v])
                        ->values()
                        ->all();
                @endphp
                <div class="w-full sm:w-64">
                    <x-select name="status" :options="array_merge([['id' => '', 'nama' => 'Semua Status']], $statusOptions)" :selected="request('status')" placeholder="Semua Status" />
                </div>
                <x-button type="submit" variant="primary" class="px-8">
                    Filter
                </x-button>
            </form>

            @if(!auth()->user()->isCeo())
                <x-button href="{{ route('admin.pengajuan.create') }}" icon="plus" tag="a">
                    Pengajuan Baru
                </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Pelanggan</th>
                            <th scope="col" class="px-6 py-4">Motor</th>
                            <th scope="col" class="px-6 py-4">Harga Cash</th>
                            <th scope="col" class="px-6 py-4">DP</th>
                            <th scope="col" class="px-6 py-4">Cicilan/Bln</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Tanggal</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($pengajuans as $p)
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
                            @endphp
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900 ">{{ $p->pelanggan->nama_pelanggan ?? '-' }}</div>
                                    <div class="text-xs text-gray-400">{{ $p->pelanggan->no_telp ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 font-medium">{{ $p->motor->nama_motor ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-gray-900 font-semibold">Rp
                                        {{ number_format($p->harga_cash, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    Rp {{ number_format($p->dp, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-gray-900 font-bold">Rp
                                        {{ number_format($p->cicilan_per_bulan, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$variant" size="sm">
                                        {{ $statusLabels[$p->status_pengajuan] ?? $p->status_pengajuan }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-gray-400 text-xs">
                                    {{ $p->tanggal_pengajuan?->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('admin.pengajuan.show', $p) }}"
                                            class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-rp-steel/5 rounded-lg transition-colors">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        @if(!auth()->user()->isCeo())
                                            <a href="{{ route('admin.pengajuan.edit', $p) }}"
                                                class="p-2 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.pengajuan.destroy', $p) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus pengajuan ini?"
                                                    class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <i data-lucide="file-text" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500">Belum ada pengajuan kredit</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        @if ($pengajuans->hasPages())
            <div class="mt-4">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
@endsection
