@extends('layouts.customer')
@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan Kredit')

@section('content')
    @php
        $labels = \App\Models\PengajuanKredit::statusLabel();
    @endphp

    <div class="w-full space-y-6 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <x-button href="{{ route('customer.pengajuan.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-700 font-bold">Status:</span>
                @php
                    $variant = match ($pengajuan->status_pengajuan) {
                        'menunggu_konfirmasi' => 'warning',
                        'diproses' => 'primary',
                        'diterima' => 'success',
                        'dibatalkan_pembeli' => 'navy',
                        'dibatalkan_penjual' => 'danger',
                        'bermasalah' => 'warning',
                        default => 'navy',
                    };
                @endphp
                <x-badge :variant="$variant" size="sm">
                    {{ $labels[$pengajuan->status_pengajuan] }}
                </x-badge>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">

                {{-- Header Info --}}
                <x-card>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Unit Kendaraan</p>
                            <h4 class="text-xl font-bold text-gray-900">{{ $pengajuan->motor->nama_motor ?? '-' }}</h4>
                            <div class="mt-2 space-y-1">
                                <p class="text-sm text-gray-600 flex items-center gap-2">
                                    <i data-lucide="tag" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $pengajuan->motor->warna ?? '' }} — {{ $pengajuan->motor->tahun_produksi ?? '' }}
                                </p>
                                <p class="text-sm text-gray-600 flex items-center gap-2">
                                    <i data-lucide="zap" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $pengajuan->motor->kapasitas_mesin ?? '' }} CC
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center md:justify-end">
                             @if ($pengajuan->motor && $pengajuan->motor->foto_1)
                                <img src="{{ Storage::url($pengajuan->motor->foto_1) }}" class="h-24 w-auto object-contain rounded-xl shadow-sm" />
                             @endif
                        </div>
                    </div>
                </x-card>

                {{-- Kredit Details --}}
                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-900">Rincian Kredit</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                            @foreach ([
                                ['Harga Cash', 'Rp ' . number_format($pengajuan->harga_cash, 0, ',', '.')],
                                ['Down Payment', 'Rp ' . number_format($pengajuan->dp, 0, ',', '.')],
                                ['Tenor', $pengajuan->jenisCicilan->lama_cicilan . ' Bulan'],
                                ['Cicilan Pokok', 'Rp ' . number_format($pengajuan->cicilan_per_bulan, 0, ',', '.')],
                                ['Biaya Asuransi', 'Rp ' . number_format($pengajuan->biaya_asuransi_per_bulan, 0, ',', '.')]
                            ] as [$k, $v])
                                <x-stat :label="$k" :value="$v" />
                            @endforeach
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold text-gray-700 mb-1">Total Cicilan / Bulan</p>
                                <p class="text-3xl font-extrabold text-rp-navy">Rp {{ number_format($pengajuan->cicilan_per_bulan + $pengajuan->biaya_asuransi_per_bulan, 0, ',', '.') }}</p>
                            </div>
                            <div class="sm:text-right">
                                <p class="text-xs font-bold text-gray-700 mb-1">Total Harga Kredit</p>
                                <p class="text-lg font-bold text-gray-900">Rp {{ number_format($pengajuan->harga_kredit, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </x-card>

                {{-- Dokumen --}}
                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-900">Dokumen Saya</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                            @foreach ([
                                ['url_ktp', 'KTP', 'user'],
                                ['url_kk', 'KK', 'users'],
                                ['url_npwp', 'NPWP', 'file-text'],
                                ['url_slip_gaji', 'Slip Gaji', 'banknote'],
                                ['url_foto', 'Foto Selfie', 'camera']
                            ] as [$field, $label, $icon])
                                <div class="group">
                                    @if ($pengajuan->$field)
                                        @php
                                            $ext = strtolower(pathinfo($pengajuan->$field, PATHINFO_EXTENSION));
                                            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
                                        @endphp
                                        <div onclick="openImagePreview('{{ Storage::url($pengajuan->$field) }}')"
                                            class="previewable relative aspect-square bg-gray-50 border border-gray-200 rounded-2xl shadow-sm hover:border-rp-navy hover:shadow-lg transition-all overflow-hidden cursor-pointer group"
                                            data-src="{{ Storage::url($pengajuan->$field) }}"
                                            data-label="{{ $label }}">
                                            
                                            @if($isImg)
                                                <img src="{{ Storage::url($pengajuan->$field) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center text-rp-navy bg-white">
                                                    <i data-lucide="file-text" class="w-10 h-10 mb-1"></i>
                                                    <span class="text-[10px] font-black uppercase tracking-widest">PDF DOC</span>
                                                </div>
                                            @endif

                                            <div class="absolute inset-0 bg-rp-navy/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-center p-2">
                                                <i data-lucide="eye" class="w-5 h-5 text-white mb-1"></i>
                                                <p class="text-[10px] text-white font-black uppercase tracking-tighter">Lihat {{ $label }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="aspect-square bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center opacity-40 grayscale">
                                            <i data-lucide="{{ $icon }}" class="w-8 h-8 text-gray-300 mb-2"></i>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center px-2">{{ $label }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </x-card>
            </div>

            {{-- Sidebar Info --}}
            <div class="space-y-6">
                {{-- Status Pembayaran DP --}}
                @if($pengajuan->status_pengajuan === 'diterima' && $pengajuan->kredit)
                <x-card class="border-gray-100 bg-white">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-0.5">
                                <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider">DP Lunas</h3>
                                <x-badge variant="success" size="sm" class="text-[9px] px-1.5 py-0">PAID</x-badge>
                            </div>
                            <p class="text-[10px] text-gray-500 line-clamp-1">
                                Diterima pada {{ $pengajuan->kredit->tanggal_mulai->format('d M Y') }}
                            </p>
                            <a href="{{ route('customer.pengajuan.invoice', $pengajuan) }}" 
                                class="download-invoice mt-2 inline-flex items-center text-[10px] font-bold text-rp-navy hover:underline"
                                data-filename="Invoice-DP-{{ $pengajuan->no_invoice }}.pdf">
                                <i data-lucide="printer" class="w-3 h-3 me-1"></i> Cetak Bukti Bayar DP
                            </a>
                        </div>
                    </div>
                </x-card>
                @endif

                {{-- Pelacakan Pengiriman --}}
                @php $pengiriman = $pengajuan->kredit?->pengiriman; @endphp
                @if($pengiriman)
                <x-card class="border-gray-100 bg-white">
                    <h3 class="text-xs font-bold text-gray-900 mb-6 border-b border-gray-50 pb-2 uppercase tracking-wider">Status Pengiriman</h3>
                    <div class="space-y-6">
                        @if ($pengiriman->status_kirim !== 'tiba')
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-rp-navy/10 flex items-center justify-center shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-rp-navy animate-pulse"></div>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-bold text-rp-navy">Sedang Dalam Perjalanan</p>
                                        <p class="text-[10px] text-gray-500">Oleh <strong class="text-gray-700">{{ $pengiriman->nama_kurir }}</strong></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 opacity-40">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center shrink-0">
                                        <i data-lucide="home" class="w-3.5 h-3.5 text-gray-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-bold text-gray-900">Tiba di Tujuan</p>
                                        <p class="text-[10px] text-gray-500">Menunggu konfirmasi kurir...</p>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                                        <div class="w-8 h-8 bg-rp-navy text-white rounded-lg flex items-center justify-center">
                                            <i data-lucide="phone" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Kontak Kurir</p>
                                            <p class="text-xs font-black text-rp-navy">{{ $pengiriman->telepon_kurir ?: 'Tidak tersedia' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                                        <i data-lucide="package-check" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 leading-none mb-1">Status</p>
                                        <p class="text-sm font-black text-emerald-600">Unit Telah Diterima</p>
                                    </div>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Tanggal Terima</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $pengiriman->tanggal_tiba?->format('d M Y') }}</p>
                                </div>
                                @if ($pengiriman->bukti_foto)
                                    <div class="relative group">
                                        <img src="{{ Storage::url($pengiriman->bukti_foto) }}"
                                            class="previewable w-full h-40 object-cover rounded-xl border border-gray-100" 
                                            data-label="Bukti Penerimaan Unit" />
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-xl cursor-zoom-in" 
                                            onclick="openImagePreview('{{ Storage::url($pengiriman->bukti_foto) }}')">
                                            <i data-lucide="maximize" class="w-6 h-6 text-white"></i>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </x-card>
                @elseif($pengajuan->status_pengajuan === 'diterima')
                <x-card class="border-gray-100 bg-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center shrink-0 border border-gray-100">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Persiapan Unit</h3>
                            <p class="text-[10px] text-gray-500 mt-0.5 leading-tight">Admin sedang menyiapkan motor & dokumen.</p>
                        </div>
                    </div>
                </x-card>
                @endif

                @if ($pengajuan->status_pengajuan === 'diproses' && !$pengajuan->kredit)
                    <x-card class="bg-rp-navy text-white border-none shadow-xl">
                        <h3 class="text-white font-bold mb-4">Langkah Berikutnya</h3>
                        <p class="text-sm text-white/70 mb-6 leading-relaxed">Pengajuan Anda telah disetujui! Silakan lakukan pembayaran DP untuk mengaktifkan kredit Anda.</p>
                        <x-button onclick="RidePay.payDP({{ $pengajuan->id }}, {{ $pengajuan->dp }})" 
                            class="w-full !bg-white !text-rp-navy hover:!bg-gray-100 shadow-xl shadow-black/20" 
                            size="lg"
                            icon="credit-card">
                            Bayar DP Sekarang
                        </x-button>
                    </x-card>
                @endif

                <x-card>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-rp-navy/5 flex items-center justify-center shrink-0">
                                <i data-lucide="calendar" class="w-4 h-4 text-rp-navy/60"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-700">Tanggal Pengajuan</p>
                                <p class="text-sm font-bold text-gray-900">{{ $pengajuan->tanggal_pengajuan?->format('d F Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-rp-navy/5 flex items-center justify-center shrink-0">
                                <i data-lucide="clock" class="w-4 h-4 text-rp-navy/60"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-700">Update Terakhir</p>
                                <p class="text-sm font-bold text-gray-900">{{ $pengajuan->updated_at?->format('d F Y, H:i') }}</p>
                            </div>
                        </div>

                        @if ($pengajuan->kredit)
                            <div class="pt-4 border-t border-gray-100">
                                <x-button href="{{ route('customer.kredit.show', $pengajuan->kredit) }}"
                                    variant="primary" class="w-full shadow-lg shadow-rp-navy/10" size="md" tag="a" icon="external-link">
                                    Lihat Detail Cicilan
                                </x-button>
                            </div>
                        @endif
                    </div>
                </x-card>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('customer.kredit.partials.modal-payment', [
        'amount' => $pengajuan->dp,
        'isDP' => true
    ])
@endpush
