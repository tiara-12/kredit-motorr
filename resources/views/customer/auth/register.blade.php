<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Pelanggan | RidePay</title>
    <link rel="icon" type="image/png" href="{{ asset('images/system/icon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 font-sans">
    <section class="min-h-screen flex items-stretch">
        {{-- Left Panel --}}
        <div
            class="hidden lg:flex lg:w-1/2 bg-rp-navy relative overflow-hidden flex-col justify-between p-12 text-white">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-rp-steel/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-72 h-72 bg-rp-steel/10 rounded-full blur-3xl"></div>

            <a href="{{ route('landing') }}" class="relative z-10 inline-block">
                <img src="{{ asset('images/system/logo.png') }}" alt="RidePay"
                    class="h-10 w-auto brightness-0 invert" />
            </a>

            <div class="relative z-10 space-y-4">
                <h1 class="font-outfit text-5xl font-extrabold leading-tight tracking-tight text-white">
                    Bergabung dengan<br />RidePay Hari Ini
                </h1>
                <p class="text-white/70 text-lg max-w-md leading-relaxed">
                    Dapatkan kemudahan akses pembiayaan motor dengan proses yang transparan dan digital.
                </p>
            </div>

            <p class="relative z-10 text-sm text-white/40">
                © {{ date('Y') }} RidePay. All rights reserved.
            </p>
        </div>

        {{-- Right Panel --}}
        <div class="flex-1 flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md space-y-8">
                <div class="lg:hidden flex justify-center mb-10">
                    <a href="{{ route('landing') }}">
                        <img src="{{ asset('images/system/logo.png') }}" alt="RidePay" class="h-10 w-auto" />
                    </a>
                </div>

                <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 ">
                    <div class="mb-8">
                        <h2 class="font-outfit text-2xl font-extrabold text-gray-900 ">Daftar Akun Baru</h2>
                        <p class="text-sm text-gray-500 mt-1">Lengkapi data diri Anda untuk memulai</p>
                    </div>

                    <form method="POST" action="{{ route('customer.register') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block mb-1 text-sm font-semibold text-gray-900 ">Nama Lengkap</label>
                            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full p-3 @error('nama_pelanggan') border-red-500 @enderror"
                                placeholder="Masukkan nama sesuai KTP" required>
                            @error('nama_pelanggan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm font-semibold text-gray-900 ">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full p-3 @error('email') border-red-500 @enderror"
                                placeholder="contoh@email.com" required>
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm font-semibold text-gray-900 ">No. Telepon</label>
                            <input type="text" name="no_telp" value="{{ old('no_telp') }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full p-3"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 text-sm font-semibold text-gray-900 ">Password</label>
                                <div class="relative">
                                    <input type="password" name="password"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full p-3 pr-10 @error('password') border-red-500 @enderror"
                                        required>
                                    <button type="button"
                                        class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-rp-navy transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block mb-1 text-sm font-semibold text-gray-900 ">Konfirmasi</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full p-3 pr-10"
                                        required>
                                    <button type="button"
                                        class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-rp-navy transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <x-button type="submit" icon="user-plus" class="w-full !mt-8" size="lg">
                            Daftar Sekarang
                        </x-button>
                    </form>

                    <div class="mt-8 pt-8 border-t border-gray-50 text-center">
                        <p class="text-sm text-gray-500">Sudah punya akun? <a href="{{ route('customer.login') }}"
                                class="text-rp-navy font-bold hover:underline">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
