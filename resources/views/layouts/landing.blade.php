<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'RidePay | Platform Kredit Motor Terpercaya')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/system/icon.png') }}" />
    <meta name="description"
        content="Platform kredit motor terpercaya, proses mudah, cicilan fleksibel. Dapatkan motor impian Anda hari ini." />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans selection:bg-rp-navy selection:text-white">
    @php
        $isLanding = request()->routeIs('landing');
    @endphp

    {{-- NAVIGATION --}}
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 ">
        <div class="max-w-screen-xl mx-auto px-4 py-3 flex items-center justify-between relative">
            {{-- Logo --}}
            <div class="flex shrink-0">
                <a href="{{ $isLanding ? '#' : route('landing') }}"
                    class="flex items-center transition-transform active:scale-95">
                    <img src="{{ asset('images/system/logo.png') }}" class="h-8" alt="RidePay Logo" />
                </a>
            </div>

            {{-- Centered Menu (Desktop) --}}
            <div class="hidden md:flex absolute left-1/2 -translate-x-1/2">
                <ul class="flex items-center gap-8 font-bold">
                    <li>
                        <a href="{{ $isLanding ? '#' : route('landing') }}"
                            class="text-sm {{ $isLanding ? 'text-rp-navy' : 'text-gray-500 hover:text-rp-navy' }} transition-colors">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('catalog') }}"
                            class="text-sm {{ request()->routeIs('catalog') ? 'text-rp-navy' : 'text-gray-500 hover:text-rp-navy' }} transition-colors">Katalog
                            Motor</a>
                    </li>
                    <li>
                        <a href="{{ $isLanding ? '#cara-kerja' : route('landing') . '#cara-kerja' }}"
                            class="text-sm text-gray-500 hover:text-rp-navy transition-colors">Cara Kerja</a>
                    </li>
                    <li>
                        <a href="{{ $isLanding ? '#kontak' : route('landing') . '#kontak' }}"
                            class="text-sm text-gray-500 hover:text-rp-navy transition-colors">Kontak</a>
                    </li>
                </ul>
            </div>

            {{-- Actions / Dropdown --}}
            <div class="flex items-center gap-3">
                @auth('customer')
                    <div class="relative">
                        <button type="button"
                            class="flex items-center gap-2.5 p-1.5 pe-4 text-sm font-medium text-gray-900 rounded-xl hover:bg-gray-50 transition-all duration-200 focus:ring-4 focus:ring-gray-100 group"
                            aria-expanded="false" data-dropdown-toggle="dropdown-user" data-dropdown-placement="bottom-end">
                            <x-avatar :name="auth('customer')->user()->nama_pelanggan" :src="auth('customer')->user()->foto
                                ? Storage::url(auth('customer')->user()->foto)
                                : null" size="sm" variant="navy" rounded="xl" />
                            <div class="hidden md:flex flex-col text-left">
                                <span
                                    class="text-sm font-bold leading-none text-gray-900 truncate max-w-[120px]">{{ auth('customer')->user()->nama_pelanggan }}</span>
                                <span class="text-xs text-gray-500 mt-1 font-medium">Pelanggan</span>
                            </div>
                            <i data-lucide="chevron-down"
                                class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors"></i>
                        </button>
                        <div class="z-50 hidden my-1 text-base list-none bg-white border border-gray-100 divide-y divide-gray-100 rounded-2xl shadow-2xl min-w-[240px] overflow-hidden"
                            id="dropdown-user">
                            <div class="px-5 py-5" role="none">
                                <div class="flex items-center gap-3">
                                    <x-avatar :name="auth('customer')->user()->nama_pelanggan" :src="auth('customer')->user()->foto
                                        ? Storage::url(auth('customer')->user()->foto)
                                        : null" size="md" variant="navy"
                                        rounded="xl" />
                                    <div class="flex flex-col text-left">
                                        <p class="text-sm font-bold text-gray-900 leading-none truncate max-w-[140px]">
                                            {{ auth('customer')->user()->nama_pelanggan }}</p>
                                        <p class="text-xs text-gray-400 mt-1.5 truncate max-w-[140px]">
                                            {{ auth('customer')->user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                            <ul class="p-2" role="none">
                                <li>
                                    <a href="{{ route('customer.dashboard') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-gray-600 hover:text-rp-navy hover:bg-rp-navy/5 rounded-xl transition-all font-bold group">
                                        <i data-lucide="layout-dashboard"
                                            class="w-4 h-4 text-gray-400 group-hover:text-rp-navy"></i>
                                        <span class="text-xs">Dashboard</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('customer.profile') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-gray-600 hover:text-rp-navy hover:bg-rp-navy/5 rounded-xl transition-all font-bold group">
                                        <i data-lucide="user" class="w-4 h-4 text-gray-400 group-hover:text-rp-navy"></i>
                                        <span class="text-xs">Profil Saya</span>
                                    </a>
                                </li>
                                <li class="my-1 border-t border-gray-50"></li>
                                <li>
                                    <form method="POST" action="{{ route('customer.logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all font-bold group">
                                            <i data-lucide="log-out"
                                                class="w-4 h-4 text-gray-400 group-hover:text-red-600"></i>
                                            <span class="text-xs">Keluar Aplikasi</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @elseauth
                    {{-- Admin Dropdown --}}
                    <div class="relative">
                        <button type="button"
                            class="flex items-center gap-2.5 p-1.5 pe-4 text-sm font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition-all duration-200 focus:ring-4 focus:ring-gray-100 group"
                            aria-expanded="false" data-dropdown-toggle="dropdown-admin"
                            data-dropdown-placement="bottom-end">
                            <x-avatar :name="auth()->user()->name" size="sm" variant="navy" rounded="xl" />
                            <div class="hidden md:flex flex-col text-left">
                                <span
                                    class="text-sm font-bold leading-none text-gray-900 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                                <span
                                    class="text-xs text-gray-500 mt-1 font-medium capitalize">{{ auth()->user()->role }}</span>
                            </div>
                            <i data-lucide="chevron-down"
                                class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors"></i>
                        </button>
                        <div class="z-50 hidden my-1 text-base list-none bg-white border border-gray-100 divide-y divide-gray-100 rounded-2xl shadow-2xl min-w-[240px] overflow-hidden"
                            id="dropdown-admin">
                            <div class="px-5 py-5" role="none">
                                <p class="text-xs font-bold text-gray-700 mb-2">Administrator</p>
                                <p class="text-sm font-bold text-gray-900 truncate" role="none">
                                    {{ auth()->user()->name }}</p>
                            </div>
                            <ul class="p-2" role="none">
                                <li>
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-gray-600 hover:text-rp-navy hover:bg-rp-navy/5 rounded-xl transition-all font-bold group">
                                        <i data-lucide="layout-dashboard"
                                            class="w-4 h-4 text-gray-400 group-hover:text-rp-navy"></i>
                                        <span class="text-xs">Dashboard Admin</span>
                                    </a>
                                </li>
                                <li class="my-1 border-t border-gray-50"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all font-bold group">
                                            <i data-lucide="log-out"
                                                class="w-4 h-4 text-gray-400 group-hover:text-red-600"></i>
                                            <span class="text-xs">Keluar</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    {{-- Guest --}}
                    <div class="flex items-center gap-2">
                        <a href="{{ route('customer.login') }}"
                            class="text-rp-navy bg-white border border-rp-navy hover:bg-rp-navy/5 focus:ring-4 focus:outline-none focus:ring-rp-navy/20 font-bold rounded-xl text-sm px-5 py-2.5 transition-all">
                            Masuk Pelanggan
                        </a>
                        <a href="{{ route('login') }}"
                            class="text-white bg-rp-navy hover:bg-rp-navy/90 focus:ring-4 focus:outline-none focus:ring-rp-navy/50 font-bold rounded-xl text-sm px-5 py-2.5 transition-all shadow-lg shadow-rp-navy/20 hidden lg:block">
                            Admin
                        </a>
                    </div>
                @endauth

                {{-- Mobile Menu Toggle --}}
                <button data-collapse-toggle="mobile-menu" type="button"
                    class="md:hidden p-2 text-gray-500 rounded-xl hover:bg-gray-100 transition-colors">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div class="hidden md:hidden border-t border-gray-50 bg-gray-50/50" id="mobile-menu">
            <ul class="flex flex-col p-4 space-y-2 font-bold text-sm">
                <li><a href="{{ $isLanding ? '#' : route('landing') }}"
                        class="block p-3 {{ $isLanding ? 'text-rp-navy bg-white shadow-sm rounded-xl' : 'text-gray-500 hover:text-rp-navy' }}">Beranda</a>
                </li>
                <li><a href="{{ route('catalog') }}"
                        class="block p-3 {{ request()->routeIs('catalog') ? 'text-rp-navy bg-white shadow-sm rounded-xl' : 'text-gray-500 hover:text-rp-navy' }}">Katalog
                        Motor</a></li>
                <li><a href="{{ $isLanding ? '#cara-kerja' : route('landing') . '#cara-kerja' }}"
                        class="block p-3 text-gray-500 hover:text-rp-navy">Cara Kerja</a></li>
                <li><a href="{{ $isLanding ? '#kontak' : route('landing') . '#kontak' }}"
                        class="block p-3 text-gray-500 hover:text-rp-navy">Kontak</a></li>
            </ul>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white border-t border-gray-800">
        <div class="mx-auto w-full max-w-screen-xl p-4 py-12 lg:py-16">
            <div class="md:flex md:justify-between gap-12">
                <div class="mb-8 md:mb-0 max-w-sm">
                    <a href="{{ route('landing') }}" class="flex items-center mb-6">
                        <img src="{{ asset('images/system/logo.png') }}" class="h-8 brightness-0 invert"
                            alt="RidePay Logo" />
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Platform solusi pembiayaan motor roda dua terpercaya dengan proses yang transparan, cicilan yang
                        fleksibel, dan pelayanan prima untuk membantu Anda memiliki kendaraan impian.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-8 sm:gap-12 sm:grid-cols-3 flex-1">
                    <div>
                        <h2 class="mb-6 text-xs font-bold text-white font-bold text-gray-700">Navigasi</h2>
                        <ul class="text-gray-400 font-medium space-y-4">
                            <li><a href="{{ $isLanding ? '#' : route('landing') }}"
                                    class="hover:text-white transition-colors">Beranda</a>
                            </li>
                            <li><a href="{{ route('catalog') }}" class="hover:text-white transition-colors">Katalog
                                    Motor</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Portal
                                    Admin</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-6 text-xs font-bold text-white font-bold text-gray-700">Legal</h2>
                        <ul class="text-gray-400 font-medium space-y-4">
                            <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                            </li>
                            <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                            </li>
                        </ul>
                    </div>
                    <div id="kontak">
                        <h2 class="mb-6 text-xs font-bold text-white font-bold text-gray-700">Kontak Kami</h2>
                        <ul class="text-gray-400 font-medium space-y-4">
                            <li class="flex items-start gap-3">
                                <i data-lucide="phone" class="w-4 h-4 text-white/50 shrink-0 mt-0.5"></i>
                                <span class="text-sm">+62 812-3456-7890</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i data-lucide="mail" class="w-4 h-4 text-white/50 shrink-0 mt-0.5"></i>
                                <span class="text-sm">info@ridepay.id</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i data-lucide="map-pin" class="w-4 h-4 text-white/50 shrink-0 mt-0.5"></i>
                                <span class="text-sm text-balance">Jakarta Selatan, Indonesia</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="my-8 border-gray-800 sm:mx-auto lg:my-10" />
            <div class="sm:flex sm:items-center sm:justify-between">
                <span class="text-sm text-gray-500 sm:text-center">© {{ date('Y') }} <a
                        href="{{ route('landing') }}" class="hover:underline">RidePay™</a>. All Rights
                    Reserved.</span>
                <div class="flex mt-4 space-x-5 sm:justify-center sm:mt-0 text-gray-500">
                    <a href="#" class="hover:text-white"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="hover:text-white"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                    <a href="#" class="hover:text-white"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                RidePayAlert.success("{{ session('success') }}");
            @endif

            @if (session('error'))
                RidePayAlert.error("{{ session('error') }}");
            @endif

            @if ($errors->any())
                RidePayAlert.error("{{ $errors->first() }}");
            @endif
        });
    </script>
    <x-image-preview-modal />
    @stack('scripts')
</body>

</html>
