<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard Pelanggan') | RidePay</title>
    <link rel="icon" type="image/png" href="{{ asset('images/system/icon.png') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 ">

    <nav class="sticky top-0 z-40 w-full sm:w-[calc(100%-16rem)] sm:ms-64 bg-white border-b border-gray-200">
        <div class="px-3 py-2 lg:px-5">
            <div class="flex items-center justify-between">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                    type="button"
                    class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <span class="sr-only">Open sidebar</span>
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div class="flex flex-col ml-3">
                    <h1 class="text-lg sm:text-xl font-bold text-gray-900 leading-tight">@yield('page-title', 'Beranda')</h1>
                </div>
                <div class="flex items-center">
                    <div class="flex items-center ms-3">
                        <div>
                            <button type="button"
                                class="flex items-center gap-2.5 p-1.5 pe-4 text-sm font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition-all duration-200 focus:ring-4 focus:ring-gray-100 group"
                                aria-expanded="false" data-dropdown-toggle="dropdown-user"
                                data-dropdown-placement="bottom-end">
                                <span class="sr-only">Open user menu</span>
                                <x-avatar :name="auth('customer')->user()->nama_pelanggan" :src="auth('customer')->user()->foto
                                    ? Storage::url(auth('customer')->user()->foto)
                                    : null" size="sm" variant="navy"
                                    rounded="xl" />
                                <div class="hidden md:flex flex-col text-left">
                                    <span
                                        class="text-sm font-bold leading-none text-gray-900">{{ auth('customer')->user()->nama_pelanggan }}</span>
                                    <span
                                        class="text-xs text-gray-500 mt-1 font-medium">{{ auth('customer')->user()->email }}</span>
                                </div>
                                <i data-lucide="chevron-down"
                                    class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors"></i>
                            </button>
                        </div>
                        <div class="z-50 hidden my-1 text-base list-none bg-white border border-gray-100 divide-y divide-gray-100 rounded-2xl shadow-2xl min-w-[240px] overflow-hidden"
                            id="dropdown-user">
                            <div class="px-5 py-5" role="none">
                                <div class="flex items-center gap-3">
                                    <x-avatar :name="auth('customer')->user()->nama_pelanggan" :src="auth('customer')->user()->foto
                                        ? Storage::url(auth('customer')->user()->foto)
                                        : null" size="md" variant="navy"
                                        rounded="xl" />
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-gray-900 leading-none" role="none">
                                                {{ auth('customer')->user()->nama_pelanggan }}
                                            </p>
                                            <x-badge variant="rp-steel" size="xs"
                                                class="!px-2 !py-0 capitalize font-bold">
                                                Pelanggan
                                            </x-badge>
                                        </div>
                                        <p class="text-xs font-medium text-gray-400 mt-1.5 truncate max-w-[150px]"
                                            role="none">
                                            {{ auth('customer')->user()->email }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <ul class="p-2" role="none">
                                <li>
                                    <a href="{{ route('customer.profile') }}"
                                        class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-gray-600 hover:text-rp-navy hover:bg-rp-navy/5 rounded-xl transition-all duration-200 group"
                                        role="menuitem">
                                        <i data-lucide="user"
                                            class="w-4 h-4 text-gray-400 group-hover:text-rp-navy transition-colors"></i>
                                        <span class="font-bold text-xs">Profil Saya</span>
                                    </a>
                                </li>
                                <li class="my-1 border-t border-gray-50"></li>
                                <li>
                                    <form method="POST" action="{{ route('customer.logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all duration-200 group"
                                            role="menuitem">
                                            <i data-lucide="log-out"
                                                class="w-4 h-4 text-gray-400 group-hover:text-red-600 transition-colors"></i>
                                            <span class="font-bold text-xs">Keluar Aplikasi</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-50 w-64 h-screen transition-transform -translate-x-full bg-rp-navy border-r border-white/5 sm:translate-x-0"
        aria-label="Sidebar">
        <div class="h-full overflow-y-auto bg-rp-navy custom-scrollbar flex flex-col">
            <div class="px-6 py-6 border-b border-white/5 mb-4 flex items-center justify-between">
                <a href="{{ route('landing') }}" class="flex items-center">
                    <img src="{{ asset('images/system/logo.png') }}" class="h-8 brightness-0 invert"
                        alt="RidePay Logo" />
                </a>
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                    class="sm:hidden text-white/50 hover:text-white">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <ul class="space-y-2 font-medium px-3 pb-4">
                <li>
                    <a href="{{ route('customer.dashboard') }}"
                        class="flex items-center p-2 text-sm text-white/70 rounded-lg hover:bg-white/10 group {{ request()->routeIs('customer.dashboard') ? 'bg-white/10 text-white' : '' }}">
                        <i data-lucide="layout-dashboard"
                            class="w-5 h-5 transition duration-75 group-hover:text-white"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <li class="pt-4 pb-2">
                    <span class="text-xs font-semibold text-white/30 font-bold text-gray-700 px-2">Menu Saya</span>
                </li>

                <li>
                    <a href="{{ route('customer.pengajuan.index') }}"
                        class="flex items-center p-2 text-sm text-white/70 rounded-lg hover:bg-white/10 group {{ request()->routeIs('customer.pengajuan.*') ? 'bg-white/10 text-white' : '' }}">
                        <i data-lucide="file-text" class="w-5 h-5 transition duration-75 group-hover:text-white"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Pengajuan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('customer.kredit.index') }}"
                        class="flex items-center p-2 text-sm text-white/70 rounded-lg hover:bg-white/10 group {{ request()->routeIs('customer.kredit.*') ? 'bg-white/10 text-white' : '' }}">
                        <i data-lucide="credit-card"
                            class="w-5 h-5 transition duration-75 group-hover:text-white"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Cicilan Saya</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <div class="p-4 sm:ml-64">
        <div class="p-4">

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

            {{-- Main Content --}}
            @yield('content')
        </div>
    </div>

    <x-image-preview-modal />
    @stack('scripts')
</body>

</html>
