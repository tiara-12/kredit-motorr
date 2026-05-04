<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Pelanggan | RidePay</title>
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
                    Pantau Cicilan Anda<br />Kapan Saja & Di Mana Saja
                </h1>
                <p class="text-white/70 text-lg max-w-md leading-relaxed">
                    Masuk ke akun pelanggan Anda untuk melihat status pengajuan, riwayat pembayaran, dan sisa tenor
                    kredit Anda secara real-time.
                </p>
            </div>

            <p class="relative z-10 text-sm text-white/40">
                © {{ date('Y') }} RidePay. All rights reserved. Customer Portal.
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
                        <h2 class="font-outfit text-2xl font-extrabold text-gray-900 ">Login Pelanggan</h2>
                        <p class="text-sm text-gray-500 mt-1">Silakan masuk untuk akses dashboard Anda</p>
                    </div>

                    <form method="POST" action="{{ route('customer.login') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-900 ">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                    <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rp-steel focus:border-rp-steel block w-full ps-10 p-3.5 @error('email') border-red-500 @enderror"
                                    placeholder="contoh@email.com" required autofocus>
                            </div>
                            @error('email')
                                <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-900 ">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                    <i data-lucide="lock" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <input type="password" name="password" class="rp-input ps-10" placeholder="••••••••"
                                    required>
                                <button type="button"
                                    class="toggle-password absolute inset-y-0 end-0 flex items-center pe-3.5 text-gray-400 hover:text-rp-navy transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center h-5">
                                <input id="remember" type="checkbox" name="remember"
                                    class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-rp-steel ">
                                <label for="remember"
                                    class="ms-2 text-sm font-medium text-gray-500 cursor-pointer">Ingat saya</label>
                            </div>
                        </div>

                        <x-button type="submit" icon="log-in" class="w-full" size="lg">
                            Masuk Dashboard
                        </x-button>
                    </form>

                    <div class="mt-8 pt-8 border-t border-gray-50 text-center">
                        <p class="text-sm text-gray-500">Belum punya akun? <a href="{{ route('customer.register') }}"
                                class="text-rp-navy font-bold hover:underline">Daftar di sini</a></p>

                        {{-- Admin Link --}}
                        <div class="mt-6">
                            <a href="{{ route('login') }}" class="text-[10px] text-gray-300 hover:text-rp-navy font-medium flex items-center justify-center gap-1 transition-colors">
                                <i data-lucide="shield-check" class="w-3 h-3"></i>
                                Portal Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                RidePayAlert.success("{{ session('success') }}");
            @endif

            @if (session('error'))
                RidePayAlert.error("{{ session('error') }}");
            @endif

            @if ($errors->any() && !$errors->has('email'))
                RidePayAlert.error("{{ $errors->first() }}");
            @endif
        });
    </script>
</body>

</html>
