@extends('layouts.app')
@section('title', 'Metode Pembayaran')
@section('page-title', 'Data Metode Pembayaran')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                    placeholder="Cari metode...">
            </form>

            @if (!auth()->user()->isCeo())
                <x-button data-modal-target="modal-create-metode" data-modal-toggle="modal-create-metode" icon="plus">
                    Tambah Metode
                </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Logo</th>
                            <th scope="col" class="px-6 py-4">Metode Pembayaran</th>
                            <th scope="col" class="px-6 py-4">Platform / Bank</th>
                            @if (!auth()->user()->isCeo())
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($metodes as $m)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($m->url_logo)
                                        <img src="{{ $m->url_logo }}" class="h-8 w-auto object-contain"
                                            alt="{{ $m->metode_pembayaran }}">
                                    @else
                                        @php
                                            $icon = 'wallet';
                                            $name = strtolower($m->metode_pembayaran);
                                            if (str_contains($name, 'cash') || str_contains($name, 'tunai')) $icon = 'banknote';
                                            elseif (str_contains($name, 'qr')) $icon = 'qr-code';
                                            elseif (str_contains($name, 'bank') || str_contains($name, 'transfer') || str_contains($name, 'va')) $icon = 'landmark';
                                        @endphp
                                        <div class="w-10 h-10 bg-rp-navy/5 text-rp-navy rounded-xl flex items-center justify-center">
                                            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-bold text-gray-900 ">{{ $m->metode_pembayaran }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 ">
                                    {{ $m->tempat_bayar ?? '-' }}
                                </td>
                                @if (!auth()->user()->isCeo())
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button
                                                onclick="editMetode({{ $m->id }},'{{ addslashes($m->metode_pembayaran) }}','{{ addslashes($m->tempat_bayar) }}','{{ $m->url_logo }}')"
                                                class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.master.metode.destroy', $m) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus metode {{ $m->metode_pembayaran }}?"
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
                                    <i data-lucide="credit-card" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500 text-sm">Belum ada data metode pembayaran</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal Create --}}
    <x-modal id="modal-create-metode" title="Tambah Metode Pembayaran">
        <form action="{{ route('admin.master.metode.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Metode <span
                        class="text-red-500">*</span></label>
                <input type="text" name="metode_pembayaran" class="rp-input" placeholder="BCA VA, GoPay, QRIS..."
                    required maxlength="30">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Tempat Bayar / Platform</label>
                <input type="text" name="tempat_bayar" class="rp-input" placeholder="Bank BCA, GoPay App..."
                    maxlength="50">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Logo (URL / Path)</label>
                <input type="text" name="url_logo" class="rp-input" placeholder="https://...">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan Metode</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit --}}
    <x-modal id="modal-edit-metode" title="Edit Metode Pembayaran">
        <form id="form-edit-metode" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Metode</label>
                <input type="text" name="metode_pembayaran" id="em-nama" class="rp-input" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Tempat Bayar / Platform</label>
                <input type="text" name="tempat_bayar" id="em-tempat" class="rp-input">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Logo (URL / Path)</label>
                <input type="text" name="url_logo" id="em-logo" class="rp-input" placeholder="https://...">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Update Metode</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editMetode(id, nama, tempat, logo) {
            document.getElementById('form-edit-metode').action = `/admin/master/metode-pembayaran/${id}`;
            document.getElementById('em-nama').value = nama;
            document.getElementById('em-tempat').value = tempat || '';
            document.getElementById('em-logo').value = logo || '';

            const $targetEl = document.getElementById('modal-edit-metode');
            let modal = null;

            if (typeof FlowbiteInstances !== 'undefined') {
                modal = FlowbiteInstances.getInstance('Modal', 'modal-edit-metode');
            }

            if (!modal) {
                modal = new Modal($targetEl);
            }

            modal.show();
        }
    </script>
@endsection
