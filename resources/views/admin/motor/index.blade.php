@extends('layouts.app')
@section('title', 'Motor')
@section('page-title', 'Motor')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1 max-w-4xl">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                        placeholder="Cari nama motor...">
                </div>
                @php
                    $jenisOptions = $jenisAll
                        ->map(fn($j) => ['id' => $j->id, 'nama' => ucfirst(str_replace('_', ' ', $j->jenis))])
                        ->values()
                        ->all();
                @endphp
                <div class="w-full sm:w-64">
                    <x-select name="jenis" :options="array_merge([['id' => '', 'nama' => 'Semua Jenis']], $jenisOptions)" :selected="request('jenis')" placeholder="Semua Jenis" />
                </div>
                <x-button type="submit" variant="primary" class="px-8">
                    Filter
                </x-button>
            </form>

            @if(!auth()->user()->isCeo())
                <x-button href="{{ route('admin.motor.create') }}" icon="plus" tag="a">
                    Tambah Motor
                </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Motor</th>
                            <th scope="col" class="px-6 py-4">Jenis</th>
                            <th scope="col" class="px-6 py-4">Harga Jual</th>
                            <th scope="col" class="px-6 py-4">Mesin</th>
                            <th scope="col" class="px-6 py-4">Tahun</th>
                            <th scope="col" class="px-6 py-4 text-center">Stok</th>
                            @if (!auth()->user()->isCeo())
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($motors as $motor)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if ($motor->foto_1)
                                            <div class="relative w-12 h-10 group cursor-pointer" onclick="openImagePreview('{{ Storage::url($motor->foto_1) }}')">
                                                <img src="{{ Storage::url($motor->foto_1) }}"
                                                    class="previewable w-full h-full object-cover rounded-lg transition-all"
                                                    data-label="{{ $motor->nama_motor }}" />
                                                <div class="absolute inset-0 bg-rp-navy/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">
                                                    <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-12 h-10 bg-gray-100 rounded-lg flex items-center justify-center ">
                                                <i data-lucide="bike" class="w-5 h-5 text-gray-400"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-bold text-gray-900 ">{{ $motor->nama_motor }}</div>
                                            <div class="text-xs text-gray-500 tracking-tight">{{ $motor->warna }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge variant="navy" size="sm">
                                        {{ ucfirst(str_replace('_', ' ', $motor->jenisMotor->jenis ?? '-')) }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-gray-900 font-bold">Rp
                                        {{ number_format($motor->harga_jual, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $motor->kapasitas_mesin ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $motor->tahun_produksi ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $stokVariant =
                                            $motor->stok > 5 ? 'success' : ($motor->stok > 0 ? 'warning' : 'danger');
                                    @endphp
                                    <x-badge :variant="$stokVariant" size="sm">
                                        {{ $motor->stok }}
                                    </x-badge>
                                </td>
                                @if (!auth()->user()->isCeo())
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('admin.motor.edit', $motor) }}"
                                                class="p-2 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.motor.destroy', $motor) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus motor {{ $motor->nama_motor }}?"
                                                    class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400 italic">
                                    <i data-lucide="bike" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-sm">Belum ada data motor</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        @if ($motors->hasPages())
            <div class="mt-4">
                {{ $motors->links() }}
            </div>
        @endif
    </div>
@endsection
