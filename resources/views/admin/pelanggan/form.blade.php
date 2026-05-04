@extends('layouts.app')
@section('title', isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('page-title', isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
    <div class="w-full animate-fade-in-up">
        <div class="flex items-center mb-6">
            <x-button href="{{ route('admin.pelanggan.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
        </div>

        <x-card>
            <h3 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-rp-navy"></i>
                {{ isset($pelanggan) ? 'Edit Data Pelanggan' : 'Tambah Pelanggan Baru' }}
            </h3>

            <form method="POST"
                action="{{ isset($pelanggan) ? route('admin.pelanggan.update', $pelanggan) : route('admin.pelanggan.store') }}"
                enctype="multipart/form-data">
                @csrf @if (isset($pelanggan))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    {{-- Left Column: Basic Info --}}
                    <div class="space-y-6">
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">Nama Lengkap <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="nama_pelanggan"
                                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan ?? '') }}"
                                class="rp-input @error('nama_pelanggan') border-red-500 @enderror" required>
                            @error('nama_pelanggan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Email</label>
                                <input type="email" name="email" value="{{ old('email', $pelanggan->email ?? '') }}"
                                    class="rp-input @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">No. Telepon</label>
                                <input type="text" name="no_telp" value="{{ old('no_telp', $pelanggan->no_telp ?? '') }}"
                                    class="rp-input @error('no_telp') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
                                @error('no_telp')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">
                                Kata Kunci / Password
                                @if (isset($pelanggan))
                                    <span class="text-xs text-gray-400 font-normal ml-1">(Kosongkan jika tidak ingin
                                        diubah)</span>
                                @endif
                            </label>
                            <div class="relative">
                                <input type="password" name="password" class="rp-input pr-11">
                                <button type="button"
                                    class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-rp-navy transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pt-4">
                            <x-image-upload name="foto" label="Foto Profil" :value="$pelanggan->foto ?? null" />
                        </div>
                    </div>

                    {{-- Right Column: Addresses Accordion --}}
                    <div class="space-y-4">
                        <p class="text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-rp-navy"></i>
                            Daftar Alamat Pelanggan
                        </p>
                        
                        <div class="space-y-3">
                            @foreach ([1, 2, 3] as $n)
                                <details class="group bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden transition-all duration-300" {{ $n === 1 ? 'open' : '' }}>
                                    <summary class="flex items-center justify-between px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors list-none">
                                        <div class="flex items-center gap-3">
                                            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-rp-navy text-white text-xs font-black">
                                                {{ $n }}
                                            </span>
                                            <span class="text-sm font-bold text-gray-700">Alamat #{{ $n }}</span>
                                        </div>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 group-open:rotate-180 transition-transform duration-300"></i>
                                    </summary>
                                    <div class="px-6 py-6 border-t border-gray-100 space-y-4 bg-white">
                                        <div>
                                            <label class="block mb-2 text-sm font-bold text-gray-700">Alamat Lengkap</label>
                                            <input type="text" name="alamat_{{ $n }}"
                                                value="{{ old('alamat_' . $n, $pelanggan->{'alamat_' . $n} ?? '') }}"
                                                class="rp-input" placeholder="Nama jalan, nomor rumah, dsb...">
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block mb-2 text-sm font-bold text-gray-700">Kota</label>
                                                <input type="text" name="kota_{{ $n }}"
                                                    value="{{ old('kota_' . $n, $pelanggan->{'kota_' . $n} ?? '') }}" class="rp-input">
                                            </div>
                                            <div>
                                                <label class="block mb-2 text-sm font-bold text-gray-700">Provinsi</label>
                                                <input type="text" name="provinsi_{{ $n }}"
                                                    value="{{ old('provinsi_' . $n, $pelanggan->{'provinsi_' . $n} ?? '') }}"
                                                    class="rp-input">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-bold text-gray-700">Kode Pos</label>
                                            <input type="text" name="kodepos_{{ $n }}"
                                                value="{{ old('kodepos_' . $n, $pelanggan->{'kodepos_' . $n} ?? '') }}"
                                                class="rp-input" maxlength="10">
                                        </div>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-10 mt-10 border-t border-gray-100">
                    <x-button type="submit" icon="save" size="lg" class="w-full sm:w-auto px-10">
                        {{ isset($pelanggan) ? 'Simpan Perubahan' : 'Tambah Pelanggan' }}
                    </x-button>
                </div>
            </form>
            </form>
        </x-card>
    </div>
@endsection
