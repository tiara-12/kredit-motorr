@extends('layouts.app')
@section('title', 'Jenis Motor')
@section('page-title', 'Data Jenis Motor')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                    placeholder="Cari jenis atau deskripsi...">
            </form>

            @if (!auth()->user()->isCeo())
                <x-button data-modal-target="modal-create-jenis" data-modal-toggle="modal-create-jenis" icon="plus">
                    Tambah Jenis
                </x-button>
            @endif
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">Jenis / Kategori</th>
                            <th scope="col" class="px-6 py-4">Deskripsi</th>
                            <th scope="col" class="px-6 py-4 text-center">Total Motor</th>
                            @if (!auth()->user()->isCeo())
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($jenis as $j)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge variant="navy" size="sm">
                                        {{ \App\Models\JenisMotor::labelList()[$j->jenis] ?? ucfirst($j->jenis) }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                    {{ $j->deskripsi_jenis ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="font-bold text-gray-900 ">{{ $j->motor_count ?? 0 }}</span>
                                    <span class="text-xs text-gray-400 tracking-tighter ms-1">Unit</span>
                                </td>
                                @if (!auth()->user()->isCeo())
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button
                                                onclick="editJenis({{ $j->id }},'{{ $j->jenis }}','{{ addslashes($j->deskripsi_jenis) }}','{{ $j->image_url }}')"
                                                class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </button>
                                            @php
                                                $label = \App\Models\JenisMotor::labelList()[$j->jenis] ?? ucfirst($j->jenis);
                                            @endphp
                                            <form method="POST" action="{{ route('admin.master.jenismotor.destroy', $j) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus jenis {{ $label }}?"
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
                                    <i data-lucide="layers" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500 text-sm">Belum ada data jenis motor</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal Create --}}
    <x-modal id="modal-create-jenis" title="Tambah Jenis Motor">
        <form action="{{ route('admin.master.jenismotor.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                @php
                    $existingKeys = $jenis->pluck('jenis')->toArray();
                    $jenisOptions = collect(\App\Models\JenisMotor::labelList())
                        ->reject(fn($v, $k) => in_array($k, $existingKeys))
                        ->map(fn($v, $k) => ['id' => $k, 'nama' => $v])
                        ->values()
                        ->all();
                @endphp
                <x-select name="jenis" label="Jenis / Kategori" :options="$jenisOptions" required="true"
                    placeholder="-- Pilih Jenis --" />
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Deskripsi</label>
                <textarea name="deskripsi_jenis" rows="3" class="rp-textarea" placeholder="Deskripsi singkat..."></textarea>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">URL Gambar (Opsional)</label>
                <input type="url" name="image_url" class="rp-input" placeholder="https://...">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan Data</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit --}}
    <x-modal id="modal-edit-jenis" title="Edit Jenis Motor">
        <form id="form-edit-jenis" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                @php
                    $fullOptions = collect(\App\Models\JenisMotor::labelList())
                        ->map(fn($v, $k) => ['id' => $k, 'nama' => $v])
                        ->values()
                        ->all();
                @endphp
                <x-select name="jenis" id="ej-jenis" label="Jenis / Kategori" :options="$fullOptions" required="true" />
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Deskripsi</label>
                <textarea name="deskripsi_jenis" id="ej-deskripsi" rows="3" class="rp-textarea"></textarea>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">URL Gambar</label>
                <input type="url" name="image_url" id="ej-image" class="rp-input">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Update Data</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editJenis(id, jenis, deskripsi, image) {
            document.getElementById('form-edit-jenis').action = `/admin/master/jenis-motor/${id}`;
            document.getElementById('ej-deskripsi').value = deskripsi;
            document.getElementById('ej-image').value = image || '';

            const labels = @json(\App\Models\JenisMotor::labelList());

            if (typeof selectOption === 'function') {
                selectOption('ej-jenis', jenis, labels[jenis] || jenis);
            }

            const $targetEl = document.getElementById('modal-edit-jenis');
            let modal = null;

            if (typeof FlowbiteInstances !== 'undefined') {
                modal = FlowbiteInstances.getInstance('Modal', 'modal-edit-jenis');
            }

            if (!modal) {
                modal = new Modal($targetEl);
            }

            modal.show();
        }
    </script>
@endsection
