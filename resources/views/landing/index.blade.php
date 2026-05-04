@extends('layouts.landing')
@section('title', 'RidePay | Kredit Motor Mudah & Terpercaya')

@section('content')

    <style>
        .carousel-slide {
            opacity: 0;
            visibility: hidden;
            transition: opacity 1.5s ease-in-out, visibility 1.5s;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .carousel-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }

        .carousel-slide.previous {
            opacity: 1;
            visibility: visible;
            z-index: 1;
        }

        .carousel-slide img {
            transition: transform 10s linear;
            transform: scale(1);
        }

        .carousel-slide.active img {
            transform: scale(1.15);
        }
    </style>

    {{-- HERO SECTION --}}
    <section class="relative bg-white overflow-hidden">
        <div id="custom-carousel" class="relative w-full h-[600px] md:h-[700px]">
            <!-- Slides wrapper -->
            <div class="relative h-full overflow-hidden">
                @php
                    $slides = [
                        [
                            'img' => asset('images/hero/hero2.webp'),
                            'title' => 'Motor Impian,<br/>Cicilan Ringan',
                            'desc' =>
                                'Pengajuan kredit motor 100% online. Proses verifikasi cepat, cicilan mulai 12 bulan, motor langsung dikirim ke rumah Anda.',
                        ],
                        [
                            'img' => asset('images/hero/hero3.webp'),
                            'title' => 'Kalkulasi Kredit<br/>Otomatis & Jelas',
                            'desc' =>
                                'Pilih tenor 12 hingga 48 bulan. Hitung estimasi cicilan seketika, tanpa biaya tersembunyi, semua tertera jelas.',
                        ],
                        [
                            'img' => asset('images/hero/hero1.webp'),
                            'title' => 'Langsung Dikirim<br/>ke Depan Pintu',
                            'desc' =>
                                'Setelah kredit disetujui, motor segera dikirim ke alamat Anda dengan kurir terpercaya beserta bukti pengiriman real-time.',
                        ],
                    ];
                @endphp

                @foreach ($slides as $s)
                    <div class="carousel-slide h-full">
                        <img src="{{ $s['img'] }}" class="absolute block w-full h-full object-cover" alt="Hero Image">
                        <div class="absolute inset-0 bg-gradient-to-r from-gray-900/90 via-gray-900/60 to-transparent"></div>
                        <div class="absolute inset-0 flex items-center px-4 md:px-12 max-w-screen-xl mx-auto">
                            <div class="max-w-2xl text-white space-y-6">
                                <h1 class="text-4xl md:text-6xl font-outfit font-extrabold leading-tight text-white">
                                    {!! $s['title'] !!}
                                </h1>
                                <p class="text-lg text-gray-300 leading-relaxed max-w-lg opacity-90">{{ $s['desc'] }}</p>
                                <div class="flex flex-wrap gap-4 pt-4">
                                    <a href="{{ route('catalog') }}"
                                        class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold text-center text-rp-navy bg-white rounded-xl hover:bg-gray-50 focus:ring-4 focus:ring-white/50 transition-all shadow-xl shadow-black/10">
                                        <i data-lucide="bike" class="w-5 h-5 me-2"></i> Lihat Katalog
                                    </a>
                                    <a href="#cara-kerja"
                                        class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold text-center text-white bg-white/10 backdrop-blur-md border border-white/20 rounded-xl hover:bg-white/20 transition-all">
                                        Pelajari Cara Kerja
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-10 left-1/2 space-x-3">
                @foreach ($slides as $i => $_)
                    <button type="button" class="carousel-dot w-3 h-3 rounded-full bg-white/40 transition-all duration-300"
                        aria-label="Slide {{ $i + 1 }}"></button>
                @endforeach
            </div>

            <!-- Controls -->
            <button type="button"
                class="carousel-arrow-prev absolute top-0 start-0 z-30 flex items-center justify-center h-full px-6 cursor-pointer group focus:outline-none">
                <span
                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/10 group-hover:bg-white/20 transition-all">
                    <i data-lucide="chevron-left" class="w-6 h-6 text-white"></i>
                </span>
            </button>
            <button type="button"
                class="carousel-arrow-next absolute top-0 end-0 z-30 flex items-center justify-center h-full px-6 cursor-pointer group focus:outline-none">
                <span
                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/10 group-hover:bg-white/20 transition-all">
                    <i data-lucide="chevron-right" class="w-6 h-6 text-white"></i>
                </span>
            </button>
        </div>
    </section>

    {{-- STATS BAR --}}
    <div class="bg-white border-b border-gray-100 ">
        <div class="max-w-screen-xl mx-auto px-4 py-8 md:py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-100 ">
                @foreach ([['500+', 'Pelanggan Puas'], ['50+', 'Model Motor'], ['1×24 Jam', 'Approval Cepat']] as [$v, $l])
                    <div class="text-center px-4 md:px-8">
                        <h2 class="text-4xl font-outfit font-extrabold text-rp-navy mb-1">{{ $v }}</h2>
                        <p class="text-gray-500 text-sm font-semibold font-bold text-gray-700">{{ $l }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- CARA KERJA --}}
    <section id="cara-kerja" class="py-20 bg-gray-50 ">
        <div class="max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-outfit font-extrabold text-gray-900 mb-4">Cara Kredit di RidePay</h2>
                <p class="text-gray-600 text-lg">Proses pengajuan motor yang simpel, transparan, dan sepenuhnya digital.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @foreach ([['1', 'Pilih Motor', 'Browse katalog dan pilih motor sesuai kebutuhan dan budget kamu.', 'bike', 'bg-rp-steel/10 text-rp-steel'], ['2', 'Ajukan Kredit', 'Isi formulir & upload dokumen. Kalkulasi cicilan otomatis.', 'file-text', 'bg-rp-steel/10 text-rp-steel'], ['3', 'Verifikasi', 'Tim kami cek dokumen & setujui kredit dalam 1×24 jam.', 'shield-check', 'bg-rp-steel/10 text-rp-steel'], ['4', 'Motor Dikirim', 'Kredit disetujui, motor langsung diantar ke alamat Anda.', 'truck', 'bg-rp-steel/10 text-rp-steel']] as [$no, $title, $desc, $icon, $colors])
                    <div
                        class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div
                            class="w-14 h-14 rounded-2xl {{ $colors }} flex items-center justify-center mb-6 relative transition-transform">
                            <i data-lucide="{{ $icon }}" class="w-7 h-7"></i>
                            <div
                                class="absolute -top-3 -right-3 w-7 h-7 rounded-full bg-gray-900 text-white flex items-center justify-center font-outfit font-bold text-xs">
                                {{ $no }}</div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MOTOR UNGGULAN --}}
    <section class="py-20 bg-white ">
        <div class="max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div class="max-w-lg">
                    <h2 class="text-3xl md:text-4xl font-outfit font-extrabold text-gray-900 mb-2">Motor Unggulan</h2>
                    <p class="text-gray-500 ">Pilihan terbaik untuk kebutuhan harian Anda dengan penawaran menarik.</p>
                </div>
                <a href="{{ route('catalog') }}" class="inline-flex items-center text-rp-navy font-bold">
                    Lihat Semua Katalog <i data-lucide="arrow-right" class="w-4 h-4 ms-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($motors as $m)
                    <div
                        class="group bg-white border border-gray-100 rounded-3xl overflow-hidden hover:shadow-2xl transition-all duration-500">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            @if ($m->foto_1)
                                <img src="{{ Storage::url($m->foto_1) }}"
                                    class="w-full h-full object-cover transition-transform duration-700"
                                    alt="{{ $m->nama_motor }}" />
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300">
                                    <i data-lucide="bike" class="w-12 h-12"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="bg-rp-navy text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                    {{ str_replace('_', ' ', $m->jenisMotor->jenis ?? 'Motor') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $m->nama_motor }}</h3>
                            <p class="text-xs text-gray-500 mb-6 flex items-center gap-2">
                                <i data-lucide="zap" class="w-3 h-3 text-rp-steel"></i>
                                {{ $m->kapasitas_mesin }} · {{ $m->tahun_produksi }} · {{ $m->warna }}
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-gray-50 ">
                                <div>
                                    <p class="text-xs font-bold text-gray-700">Harga OTR</p>
                                    <p class="text-lg font-extrabold text-rp-navy ">Rp
                                        {{ number_format($m->harga_jual, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('motor.detail', $m) }}"
                                    class="w-10 h-10 bg-gray-100 text-gray-900 rounded-xl flex items-center justify-center group-hover:bg-rp-navy group-hover:text-white transition-all">
                                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-gray-400">
                        <i data-lucide="bike" class="w-16 h-16 mx-auto mb-4 opacity-20"></i>
                        <p>Belum ada unit motor yang ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- WHY US SECTION --}}
    <section class="py-24 bg-gray-50 overflow-hidden relative">
        <div
            class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_20%_30%,#e0e7ff_0%,transparent_50%)] opacity-50">
        </div>
        <div class="max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-outfit font-extrabold text-gray-900 leading-tight mb-8">Platform Kredit
                        Motor<br />Paling
                        Terpercaya di Indonesia</h2>
                    <div class="space-y-8">
                        @foreach ([['shield-check', 'Proses Aman & Transparan', 'Data Anda dienkripsi dengan standar keamanan tinggi.'], ['calculator', 'Cicilan Kompetitif', 'Bunga ringan dengan kalkulasi yang transparan sejak awal.'], ['clock', 'Persetujuan Instan', 'Dapatkan jawaban status kredit Anda dalam waktu kurang dari 24 jam.'], ['truck', 'Layanan Pengantaran', 'Unit motor diantar langsung ke rumah dengan kondisi prima.']] as [$icon, $title, $desc])
                            <div class="flex gap-6">
                                <div class="w-14 h-14 bg-rp-steel/10 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $icon }}" class="w-6 h-6 text-rp-steel"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $title }}</h4>
                                    <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-rp-steel blur-[100px] opacity-20 -z-10"></div>
                    <img src="{{ asset('images/hero/hero3.webp') }}"
                        class="rounded-[40px] shadow-2xl border border-white/10 w-full h-[500px] object-cover"
                        alt="RidePay Experience" />
                    <div
                        class="absolute -bottom-10 -left-10 bg-white p-8 rounded-3xl shadow-2xl border border-gray-100 flex items-center gap-6">
                        <div class="w-16 h-16 bg-rp-steel/10 text-rp-steel rounded-2xl flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-gray-900 ">500+</p>
                            <p class="text-sm font-bold text-gray-500 font-bold text-gray-700">Kredit Disetujui</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CALL TO ACTION --}}
    <section class="py-20">
        <div class="max-w-screen-xl mx-auto px-4">
            <div
                class="bg-rp-navy rounded-[40px] p-10 md:p-20 text-center relative overflow-hidden shadow-2xl shadow-rp-navy/20">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mt-20 -mr-20"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mb-20 -ml-20"></div>

                <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                    <h2 class="text-3xl md:text-5xl font-outfit font-extrabold text-white leading-tight">Siap Memiliki
                        Motor Impian Anda Sekarang?</h2>
                    <p class="text-blue-100 text-lg opacity-80">Mulai perjalanan Anda dengan RidePay. Pilih motor, hitung
                        cicilan, dan ajukan hari ini.</p>
                    <div class="flex flex-wrap justify-center gap-4 pt-8">
                        <a href="{{ route('catalog') }}"
                            class="bg-white text-rp-navy hover:bg-gray-50 font-bold px-10 py-4 rounded-2xl shadow-xl transition-all">
                            Lihat Katalog Motor
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank"
                            class="bg-green-500 text-white hover:bg-green-600 font-bold px-10 py-4 rounded-2xl shadow-xl transition-all active:scale-95 flex items-center gap-2">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                            Hubungi WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
