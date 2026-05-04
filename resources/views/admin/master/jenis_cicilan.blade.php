@extends('layouts.app')
@section('title', 'Jenis Cicilan')
@section('page-title', 'Data Jenis Cicilan')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="rp-input ps-11"
                    placeholder="Cari lama cicilan...">
            </form>

            @if(auth()->user()->role !== 'ceo')
            <x-button data-modal-target="modal-create-cicilan" data-modal-toggle="modal-create-cicilan" icon="plus">
                Tambah Tenor
            </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Lama Cicilan</th>
                            <th scope="col" class="px-6 py-4 text-center">Margin Kredit</th>
                            <th scope="col" class="px-6 py-4 text-center">Penggunaan</th>
                            @if(auth()->user()->role !== 'ceo')
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($cicilan as $c)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-bold text-gray-900 ">{{ $c->lama_cicilan }} Bulan</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-rp-navy font-bold">{{ $c->margin_kredit }}%</span>
                                    <div class="text-xs text-gray-400 tracking-tighter">Margin</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <x-badge variant="steel" size="sm">
                                        {{ $c->pengajuan_kredit_count }} Kali
                                    </x-badge>
                                </td>
                                @if(auth()->user()->role !== 'ceo')
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            onclick="editCicilan({{ $c->id }},{{ $c->lama_cicilan }},{{ $c->margin_kredit }})"
                                            class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.master.jeniscicilan.destroy', $c) }}"
                                            class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" data-confirm="Hapus tenor {{ $c->lama_cicilan }} bulan?"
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
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <i data-lucide="clock" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500 text-sm">Belum ada data tenor cicilan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal Create --}}
    <x-modal id="modal-create-cicilan" title="Tambah Tenor Baru" size="sm">
        <form action="{{ route('admin.master.jeniscicilan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Lama Cicilan (Bulan)</label>
                <input type="number" name="lama_cicilan"
                    class="rp-input"
                    placeholder="12" required min="1">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Margin Kredit (%)</label>
                <input type="number" step="0.01" name="margin_kredit"
                    class="rp-input"
                    placeholder="8.5" required min="0">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan Tenor</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit --}}
    <x-modal id="modal-edit-cicilan" title="Edit Tenor" size="sm">
        <form id="form-edit-cicilan" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Lama Cicilan (Bulan)</label>
                <input type="number" name="lama_cicilan" id="edit-lama-cicilan"
                    class="rp-input"
                    required min="1">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Margin Kredit (%)</label>
                <input type="number" step="0.01" name="margin_kredit" id="edit-margin-kredit"
                    class="rp-input"
                    required min="0">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Update Tenor</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editCicilan(id, lama, margin) {
            document.getElementById('form-edit-cicilan').action = `/admin/master/jenis-cicilan/${id}`;
            document.getElementById('edit-lama-cicilan').value = lama;
            document.getElementById('edit-margin-kredit').value = margin;

            const $targetEl = document.getElementById('modal-edit-cicilan');
            const modal = new Modal($targetEl);
            modal.show();
        }
    </script>
@endsection
