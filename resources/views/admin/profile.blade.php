@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Pengguna')

@section('content')
    <div class="max-w-4xl mx-auto animate-fade-in-up">
        <x-card>
            <div class="flex items-center gap-6 mb-8 pb-8 border-b border-gray-100">
                <x-avatar :name="$user->name" size="xl" variant="navy" rounded="2xl" />
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                    <div class="flex items-center gap-2 mt-2">
                        <x-badge variant="navy" size="sm"
                            class="capitalize font-bold">{{ $user->role ?? 'Admin' }}</x-badge>
                        <span class="text-sm text-gray-400 font-medium">{{ $user->email }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="rp-input @error('name') border-red-500 @enderror"
                            required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="rp-input @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Nomor Telepon {!! $user->isKurir() ? '<span class="text-red-500">*</span>' : '(Opsional)' !!}</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            placeholder="0812xxxxxxxx"
                            class="rp-input @error('phone') border-red-500 @enderror"
                            {{ $user->isKurir() ? 'required' : '' }}>
                        @error('phone')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Password Baru (Opsional)</label>
                        <div class="relative group">
                            <input type="password" name="password" id="password"
                                class="rp-input pr-12"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePasswordVisibility('password', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-rp-navy transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-gray-400 font-medium">Kosongkan jika tidak ingin mengganti password
                        </p>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Konfirmasi Password</label>
                        <div class="relative group">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="rp-input pr-12"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-rp-navy transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-10 flex justify-end border-t border-gray-50 mt-4">
                    <x-button type="submit" icon="save" size="lg" class="w-full sm:w-auto px-12">
                        Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            
            if (window.lucide) {
                lucide.createIcons();
            }
        }
    </script>
@endsection
