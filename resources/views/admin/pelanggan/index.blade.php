@extends('layouts.app')
@section('title', 'Pelanggan')
@section('page-title', 'Pelanggan')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                    placeholder="Cari nama, email, telepon...">
            </form>

            @if(!auth()->user()->isCeo())
                <x-button href="{{ route('admin.pelanggan.create') }}" icon="user-plus" tag="a">
                    Tambah Pelanggan
                </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Pelanggan</th>
                            <th scope="col" class="px-6 py-4">Telepon</th>
                            <th scope="col" class="px-6 py-4">Kota</th>
                            <th scope="col" class="px-6 py-4">Terdaftar</th>
                            @if (!auth()->user()->isCeo())
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($pelanggans as $p)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :name="$p->nama_pelanggan" :src="$p->foto ? Storage::url($p->foto) : null" size="sm" previewable="true" />
                                        <div>
                                            <div class="text-sm font-bold text-gray-900 ">{{ $p->nama_pelanggan }}</div>
                                            <div class="text-xs text-gray-500 ">{{ $p->email ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-700 ">
                                    {{ $p->no_telp ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 ">
                                    {{ $p->kota_1 ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $p->created_at?->format('d M Y') }}
                                </td>
                                @if (!auth()->user()->isCeo())
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('admin.pelanggan.show', $p) }}"
                                                class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            <a href="{{ route('admin.pelanggan.edit', $p) }}"
                                                class="p-2 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.pelanggan.destroy', $p) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus pelanggan {{ $p->nama_pelanggan }}?"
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
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                    <i data-lucide="users" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-sm">Belum ada data pelanggan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        @if ($pelanggans->hasPages())
            <div class="mt-4">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>
@endsection
