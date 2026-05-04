@extends('layouts.app')
@section('title', 'Asuransi')
@section('page-title', 'Data Asuransi')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                    placeholder="Cari asuransi...">
            </form>

            @if(auth()->user()->role !== 'ceo')
            <x-button data-modal-target="modal-create-asuransi" data-modal-toggle="modal-create-asuransi" icon="plus">
                Tambah Asuransi
            </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nama Asuransi / Perusahaan</th>
                            <th scope="col" class="px-6 py-4 text-center">Margin</th>
                            <th scope="col" class="px-6 py-4">No. Rekening</th>
                            @if(auth()->user()->role !== 'ceo')
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($asuransis as $a)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900 ">{{ $a->nama_asuransi }}</div>
                                    <div class="text-xs text-gray-500 ">{{ $a->nama_perusahaan }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-rp-navy font-bold">{{ $a->margin_asuransi }}%</span>
                                    <div class="text-xs text-gray-400 tracking-tighter">Per Tahun</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-600 ">
                                    {{ $a->no_rekening ?? '-' }}
                                </td>
                                @if(auth()->user()->role !== 'ceo')
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            onclick="editAsuransi({{ $a->id }},'{{ addslashes($a->nama_perusahaan) }}','{{ addslashes($a->nama_asuransi) }}',{{ $a->margin_asuransi }},'{{ $a->no_rekening }}','{{ $a->url_logo }}')"
                                            class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.master.asuransi.destroy', $a) }}"
                                            class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" data-confirm="Hapus asuransi {{ $a->nama_asuransi }}?"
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
                                    <i data-lucide="shield-check" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500 text-sm">Belum ada data asuransi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal Create --}}
    <x-modal id="modal-create-asuransi" title="Tambah Asuransi Baru">
        <form action="{{ route('admin.master.asuransi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="rp-input" placeholder="PT. Asuransi Jaya" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Asuransi (Label)</label>
                <input type="text" name="nama_asuransi" class="rp-input" placeholder="Asuransi Motor Pro" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Margin (%/tahun)</label>
                    <input type="number" step="0.01" name="margin_asuransi" class="rp-input" placeholder="2.5" required>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">No. Rekening</label>
                    <input type="text" name="no_rekening" class="rp-input" placeholder="123456789">
                </div>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">URL Logo</label>
                <input type="url" name="url_logo" class="rp-input" placeholder="https://...">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan Data</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit --}}
    <x-modal id="modal-edit-asuransi" title="Edit Data Asuransi">
        <form id="form-edit-asuransi" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" id="ea-perusahaan" class="rp-input" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Asuransi (Label)</label>
                <input type="text" name="nama_asuransi" id="ea-nama" class="rp-input" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Margin (%)</label>
                    <input type="number" step="0.01" name="margin_asuransi" id="ea-margin" class="rp-input"
                        required>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">No. Rekening</label>
                    <input type="text" name="no_rekening" id="ea-rekening" class="rp-input">
                </div>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">URL Logo</label>
                <input type="url" name="url_logo" id="ea-logo" class="rp-input">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Update Data</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editAsuransi(id, perusahaan, nama, margin, rekening, logo) {
            document.getElementById('form-edit-asuransi').action = `/admin/master/asuransi/${id}`;
            document.getElementById('ea-perusahaan').value = perusahaan;
            document.getElementById('ea-nama').value = nama;
            document.getElementById('ea-margin').value = margin;
            document.getElementById('ea-rekening').value = rekening;
            document.getElementById('ea-logo').value = logo;

            const $targetEl = document.getElementById('modal-edit-asuransi');
            let modal = null;

            if (typeof FlowbiteInstances !== 'undefined') {
                modal = FlowbiteInstances.getInstance('Modal', 'modal-edit-asuransi');
            }

            if (!modal) {
                modal = new Modal($targetEl);
            }

            modal.show();
        }
    </script>
@endsection
