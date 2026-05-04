@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan Kredit')

@section('content')
    @php
        $colors = [
            'menunggu_konfirmasi' => 'bg-amber-100 text-amber-800',
            'diproses' => 'bg-blue-100 text-blue-800',
            'diterima' => 'bg-emerald-100 text-emerald-800',
            'dibatalkan_pembeli' => 'bg-gray-100 text-gray-800',
            'dibatalkan_penjual' => 'bg-red-100 text-red-800',
            'bermasalah' => 'bg-orange-100 text-orange-800',
        ];
        $labels = \App\Models\PengajuanKredit::statusLabel();
        $badgeClass = $colors[$pengajuan->status_pengajuan] ?? 'bg-gray-100 text-gray-800';
    @endphp

    <div class="w-full space-y-6 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <x-button href="{{ route('admin.pengajuan.index') }}" variant="secondary" icon="arrow-left" tag="a">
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
                            <p class="text-xs font-bold text-gray-700 mb-2">Informasi Pelanggan</p>
                            <h4 class="text-xl font-bold text-gray-900 ">{{ $pengajuan->pelanggan->nama_pelanggan ?? '-' }}</h4>
                            <div class="mt-2 space-y-1">
                                <p class="text-sm text-gray-600 flex items-center gap-2">
                                    <i data-lucide="mail" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $pengajuan->pelanggan->email ?? '-' }}
                                </p>
                                <p class="text-sm text-gray-600 flex items-center gap-2">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $pengajuan->pelanggan->no_telp ?? '-' }}
                                </p>
                            </div>
                            <a href="{{ route('admin.pelanggan.show', $pengajuan->id_pelanggan) }}"
                                class="inline-flex items-center mt-4 text-xs font-bold text-rp-steel hover:underline">
                                Lihat Profil Lengkap <i data-lucide="arrow-right" class="ms-1 w-3 h-3"></i>
                            </a>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700 mb-2">Informasi Kendaraan</p>
                            <h4 class="text-xl font-bold text-gray-900 ">{{ $pengajuan->motor->nama_motor ?? '-' }}</h4>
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
                    </div>
                </x-card>

                {{-- Kredit Details --}}
                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900 ">Rincian Kredit</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                            @foreach ([['Harga Cash', 'Rp ' . number_format($pengajuan->harga_cash, 0, ',', '.')], ['Down Payment', 'Rp ' . number_format($pengajuan->dp, 0, ',', '.')], ['Tenor', $pengajuan->jenisCicilan->lama_cicilan . ' Bulan'], ['Margin Kredit', $pengajuan->jenisCicilan->margin_kredit . '%'], ['Cicilan Pokok', 'Rp ' . number_format($pengajuan->cicilan_per_bulan, 0, ',', '.')], ['Biaya Asuransi', 'Rp ' . number_format($pengajuan->biaya_asuransi_per_bulan, 0, ',', '.')]] as [$k, $v])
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
                                <p class="text-lg font-bold text-gray-900 ">Rp {{ number_format($pengajuan->harga_kredit, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </x-card>

                @if($pengajuan->status_pengajuan === 'diterima')
                {{-- Payment Details --}}
                <x-card padding="0" class="border-rp-navy/20 shadow-rp-navy/5">
                    <div class="px-6 py-4 border-b border-gray-100 bg-rp-navy/5 flex items-center justify-between">
                        <h3 class="font-bold text-rp-navy flex items-center gap-2">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                            Informasi Pembayaran DP
                        </h3>
                        <x-button href="{{ route('admin.pengajuan.invoice', $pengajuan) }}" 
                            variant="primary" size="xs" tag="a" icon="printer"
                            class="download-invoice"
                            data-filename="Struk-DP-{{ $pengajuan->no_invoice }}.pdf">
                            Cetak Struk DP
                         </x-button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <x-stat label="Status Pembayaran DP" value="Lunas" variant="success" />
                            <x-stat label="Jumlah Bayar DP" value="Rp {{ number_format($pengajuan->dp, 0, ',', '.') }}" />
                            <x-stat label="Metode Pembayaran" value="{{ $pengajuan->kredit->metodePembayaran->metode_pembayaran ?? 'Digital' }}" />
                        </div>
                        @if($pengajuan->kredit && $pengajuan->kredit->tanggal_mulai)
                        <div class="mt-4 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-rp-navy/10 text-rp-navy rounded-xl flex items-center justify-center">
                                    <i data-lucide="calendar" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Tanggal Pembayaran</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $pengajuan->kredit->tanggal_mulai->format('d F Y') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </x-card>
                @endif

                {{-- Dokumen --}}
                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 ">
                        <h3 class="font-bold text-gray-900 ">Dokumen Pendukung</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                            @foreach ([['url_ktp', 'Foto KTP', 'user'], ['url_kk', 'Kartu Keluarga', 'users'], ['url_npwp', 'NPWP', 'file-text'], ['url_slip_gaji', 'Slip Gaji 3 Bulan', 'banknote'], ['url_foto', 'Foto Selfie', 'camera']] as [$field, $label, $icon])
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
                                                <p class="text-[10px] text-white font-black uppercase tracking-tighter">{{ $label }}</p>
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

            {{-- Sidebar Action --}}
            <div class="space-y-6">
                @if (!auth()->user()->isCeo() && !in_array($pengajuan->status_pengajuan, ['diterima', 'dibatalkan_pembeli', 'dibatalkan_penjual']))
                    {{-- Update Status --}}
                    <x-card>
                        <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2">
                            Update Status
                        </h3>
                        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}" class="space-y-6">
                            @csrf @method('PUT')

                            @if($pengajuan->keterangan_status)
                                <div class="p-4 bg-gray-50 border border-gray-100 rounded-2xl">
                                    <p class="text-sm font-bold text-gray-700 mb-1">Keterangan</p>
                                    <p class="text-sm text-gray-600 leading-relaxed">{{ $pengajuan->keterangan_status }}</p>
                                </div>
                            @endif

                            <div class="space-y-3">
                                @if ($pengajuan->status_pengajuan === 'menunggu_konfirmasi')
                                    <button type="submit" name="status_pengajuan" value="diproses" class="w-full py-4 px-4 flex items-center justify-center gap-2 bg-rp-navy hover:bg-black text-white font-bold rounded-2xl transition-all shadow-xl shadow-rp-navy/10">
                                        Proses Berkas Sekarang
                                    </button>
                                @endif

                                @if ($pengajuan->status_pengajuan === 'bermasalah')
                                    <button type="submit" name="status_pengajuan" value="diproses" class="w-full py-4 px-4 flex items-center justify-center gap-2 bg-rp-navy/10 hover:bg-rp-navy/20 text-rp-navy font-bold rounded-2xl transition-all">
                                        Lanjutkan Proses
                                    </button>
                                @endif

                                @if ($pengajuan->status_pengajuan === 'diproses')
                                    <button type="submit" name="status_pengajuan" value="bermasalah" class="w-full py-4 px-4 flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-2xl transition-all shadow-xl shadow-orange-500/10">
                                        Bermasalah
                                    </button>
                                @endif

                                <button type="submit" name="status_pengajuan" value="dibatalkan_penjual" class="w-full py-4 px-4 flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-2xl transition-all shadow-xl shadow-red-600/10">
                                    Tolak
                                </button>
                            </div>
                        </form>
                    </x-card>
                @endif

                {{-- Timeline Info --}}
                <x-card class="bg-white">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-rp-navy/5 flex items-center justify-center shrink-0">
                                <i data-lucide="calendar" class="w-4 h-4 text-rp-navy/60"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-700">Tanggal Pengajuan</p>
                                <p class="text-sm font-bold text-gray-900 ">{{ $pengajuan->tanggal_pengajuan?->format('d F Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-rp-navy/5 flex items-center justify-center shrink-0">
                                <i data-lucide="clock" class="w-4 h-4 text-rp-navy/60"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-700">Update Terakhir</p>
                                <p class="text-sm font-bold text-gray-900 ">{{ $pengajuan->updated_at?->format('d F Y, H:i') }}</p>
                            </div>
                        </div>

                        @if ($pengajuan->kredit)
                            <div class="pt-4 border-t border-gray-100 ">
                                <x-button href="{{ route('admin.kredit.show', $pengajuan->kredit) }}"
                                    variant="primary" class="w-full shadow-lg shadow-rp-navy/10" size="md" tag="a" icon="external-link">
                                    Lihat Detail Kredit
                                </x-button>
                            </div>
                        @endif
                    </div>
                </x-card>
            </div>
        </div>
    </div>
@endsection
