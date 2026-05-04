@extends('layouts.app')
@section('title', 'Pengiriman')
@section('page-title', 'Pengiriman')


@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1 max-w-4xl">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                        placeholder="Cari invoice atau pelanggan...">
                </div>
                <div class="w-full sm:w-64">
                    <x-select name="status" :options="[
                        ['id' => '', 'nama' => 'Semua Status'],
                        ['id' => 'sedang_dikirim', 'nama' => 'Sedang Dikirim'],
                        ['id' => 'tiba', 'nama' => 'Sudah Tiba'],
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
                            <th scope="col" class="px-6 py-4">No Invoice</th>
                            <th scope="col" class="px-6 py-4">Pelanggan</th>
                            <th scope="col" class="px-6 py-4">Motor</th>
                            <th scope="col" class="px-6 py-4">Kurir</th>
                            <th scope="col" class="px-6 py-4">Tgl Kirim</th>
                            <th scope="col" class="px-6 py-4 text-center">Status</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($pengirimens as $pg)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-gray-900 ">
                                    {{ $pg->no_invoice }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-gray-900 ">
                                        {{ $pg->kredit->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 ">
                                    {{ $pg->kredit->pengajuan->motor->nama_motor ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $pg->nama_kurir }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $pg->tanggal_kirim?->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <x-badge :variant="$pg->status_kirim === 'tiba' ? 'success' : 'primary'" size="xs">
                                        {{ $pg->status_kirim === 'tiba' ? 'Sudah Tiba' : 'Dikirim' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.pengiriman.show', $pg) }}"
                                        class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors inline-block">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <i data-lucide="truck" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500">Belum ada data pengiriman</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        @if ($pengirimens->hasPages())
            <div class="mt-4">
                {{ $pengirimens->links() }}
            </div>
        @endif
    </div>
@endsection
