@extends('layouts.app')
@section('title', isset($motor) ? 'Edit Motor' : 'Tambah Motor')
@section('page-title', isset($motor) ? 'Edit Motor' : 'Tambah Motor')

@section('content')
    <div class="w-full animate-fade-in-up">
        <div class="flex items-center mb-6">
            <x-button href="{{ route('admin.motor.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
        </div>

        <x-card>
            <h3 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="bike" class="w-5 h-5 text-rp-navy"></i>
                {{ isset($motor) ? 'Edit Data Motor' : 'Tambah Motor Baru' }}
            </h3>

            <form method="POST"
                action="{{ isset($motor) ? route('admin.motor.update', $motor) : route('admin.motor.store') }}"
                enctype="multipart/form-data">
                @csrf @if (isset($motor))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    {{-- Left Column: Motor Details --}}
                    <div class="lg:col-span-2 space-y-6">
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700 ">Nama Motor <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="nama_motor"
                                value="{{ old('nama_motor', $motor->nama_motor ?? '') }}"
                                class="rp-input @error('nama_motor') border-red-500 @enderror" placeholder="Honda Vario 160"
                                required>
                            @error('nama_motor')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                @php
                                    $jenisOptions = $jenisAll->map(
                                        fn($j) => [
                                            'id' => $j->id,
                                            'nama' => ucfirst(str_replace('_', ' ', $j->jenis)),
                                        ],
                                    );
                                @endphp
                                <x-select name="id_jenis" label="Jenis Motor" :options="$jenisOptions" :selected="old('id_jenis', $motor->id_jenis ?? '')"
                                    required="true" placeholder="-- Pilih Jenis --" />
                                @error('id_jenis')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 ">Harga Jual (Rp) <span
                                        class="text-red-600">*</span></label>
                                <input type="number" name="harga_jual"
                                    value="{{ old('harga_jual', $motor->harga_jual ?? '') }}"
                                    class="rp-input @error('harga_jual') border-red-500 @enderror" placeholder="26500000"
                                    required>
                                @error('harga_jual')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 ">Warna</label>
                                <input type="text" name="warna" value="{{ old('warna', $motor->warna ?? '') }}"
                                    class="rp-input" placeholder="Pearl Black">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 ">Kapasitas Mesin</label>
                                <input type="text" name="kapasitas_mesin"
                                    value="{{ old('kapasitas_mesin', $motor->kapasitas_mesin ?? '') }}" class="rp-input"
                                    placeholder="160cc">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 ">Tahun Produksi</label>
                                <input type="text" name="tahun_produksi"
                                    value="{{ old('tahun_produksi', $motor->tahun_produksi ?? '') }}" class="rp-input"
                                    placeholder="2024" maxlength="4">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 ">Stok <span
                                        class="text-red-600">*</span></label>
                                <input type="number" name="stok" value="{{ old('stok', $motor->stok ?? 0) }}"
                                    class="rp-input @error('stok') border-red-500 @enderror" min="0" required>
                                @error('stok')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700 ">Deskripsi</label>
                            <textarea name="deskripsi_motor" rows="4" class="rp-textarea" placeholder="Deskripsi motor...">{{ old('deskripsi_motor', $motor->deskripsi_motor ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Right Column: Photos --}}
                    <div class="space-y-6">
                        <p class="text-sm font-bold text-gray-700 flex items-center gap-2 pb-2 border-b border-gray-100">
                            <i data-lucide="image" class="w-4 h-4 text-rp-navy"></i>
                            Foto Unit Motor
                        </p>
                        <div class="space-y-6">
                            @foreach ([1, 2, 3] as $n)
                                <x-image-upload name="foto_{{ $n }}" :label="'Foto ' . $n . ($n === 1 ? ' (Utama)' : '')" :value="$motor->{'foto_' . $n} ?? null"
                                    onlyImage="true" />
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-10 mt-10 border-t border-gray-100">
                    <x-button type="submit" icon="save" size="lg" class="w-full sm:w-auto px-10">
                        {{ isset($motor) ? 'Simpan Perubahan' : 'Tambah Motor' }}
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
