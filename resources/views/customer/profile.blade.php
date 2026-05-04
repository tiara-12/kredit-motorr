@extends('layouts.customer')
@section('title', 'Profil Saya')
@section('page-title', 'Pengaturan Profil')

@section('content')
    <div class="max-w-5xl mx-auto animate-fade-in-up">
        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Identity Header Section --}}
            <div class="relative overflow-hidden rounded-3xl bg-white border border-gray-100 shadow-sm mb-6">
                {{-- Decorative Background --}}
                <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-r from-rp-navy to-rp-steel opacity-10"></div>
                
                <div class="relative px-8 pt-16 pb-8 flex flex-col md:flex-row items-center md:items-end gap-6">
                    <div class="relative group {{ $pelanggan->foto ? 'cursor-pointer' : 'cursor-default' }}" 
                        @if($pelanggan->foto) onclick="openImagePreview('profile-photo-main')" @endif>
                        <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-white shadow-xl bg-gray-50 flex items-center justify-center">
                            @if($pelanggan->foto)
                                <img id="preview-profile-photo-main" src="{{ Storage::url($pelanggan->foto) }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full bg-rp-navy/5 flex items-center justify-center text-rp-navy">
                                    <i data-lucide="user" class="w-12 h-12 opacity-20"></i>
                                </div>
                            @endif
                        </div>
                        @if($pelanggan->foto)
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl flex items-center justify-center text-white">
                                <i data-lucide="eye" class="w-6 h-6"></i>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 text-center md:text-left mb-2">
                        <h2 class="text-2xl font-bold text-gray-900 leading-tight">{{ $pelanggan->nama_pelanggan }}</h2>
                        <div class="flex flex-wrap justify-center md:justify-start items-center gap-3 mt-2">
                            <span class="flex items-center gap-1.5 text-sm text-gray-500 font-medium bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                                <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                                {{ $pelanggan->email }}
                            </span>
                            <span class="flex items-center gap-1.5 text-sm text-rp-navy font-bold bg-rp-navy/5 px-3 py-1 rounded-full border border-rp-navy/10">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                Status: Terverifikasi
                            </span>
                        </div>
                    </div>

                    <div class="pb-2">
                        <x-button type="submit" icon="save" size="lg" class="shadow-lg shadow-rp-navy/20">
                            Simpan Perubahan
                        </x-button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left Column: Photo Upload --}}
                <div class="lg:col-span-1 space-y-6">
                    <x-card>
                        <h3 class="text-sm font-bold text-gray-700 mb-6 flex items-center gap-2">
                            <i data-lucide="camera" class="w-4 h-4 text-rp-navy"></i> Foto Profil
                        </h3>
                        <div class="space-y-4">
                            <x-image-upload 
                                name="foto" 
                                id="profile-photo-main"
                                :value="$pelanggan->foto ?? null"
                            />
                        </div>
                    </x-card>
                </div>

                {{-- Right Column: Information Form --}}
                <div class="lg:col-span-2 space-y-6">
                    <x-card>
                        <h3 class="text-sm font-bold text-gray-700 mb-8 flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4 text-rp-navy"></i> Informasi Pribadi
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                        <i data-lucide="user" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                                        class="rp-input pl-11" required>
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">No. Telepon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                        <i data-lucide="phone" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" name="no_telp" value="{{ old('no_telp', $pelanggan->no_telp) }}"
                                        class="rp-input pl-11">
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Email Aktif</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                        <i data-lucide="mail" class="w-4 h-4"></i>
                                    </div>
                                    <input type="email" value="{{ $pelanggan->email }}" disabled
                                        class="bg-gray-100 border border-gray-200 text-gray-400 text-sm rounded-2xl block w-full pl-11 p-4 cursor-not-allowed">
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block mb-2 text-sm font-bold text-gray-700">Alamat Lengkap</label>
                                <textarea name="alamat_1" rows="4" 
                                    class="rp-textarea">{{ old('alamat_1', $pelanggan->alamat_1) }}</textarea>
                            </div>
                        </div>
                    </x-card>

                    {{-- Security Section --}}
                    <x-card>
                        <h3 class="text-sm font-bold text-gray-700 mb-8 flex items-center gap-2">
                            <i data-lucide="lock" class="w-4 h-4 text-rp-navy"></i> Keamanan Akun
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="password" 
                                        class="rp-input"
                                        placeholder="Kosongkan jika tidak diubah">
                                    <button type="button"
                                        class="toggle-password absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-rp-navy transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Konfirmasi Password</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" 
                                        class="rp-input"
                                        placeholder="Ketik ulang password">
                                    <button type="button"
                                        class="toggle-password absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-rp-navy transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
            </div>
        </form>
    </div>
@endsection
