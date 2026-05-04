@extends('layouts.customer')
@section('title', 'Detail Cicilan')
@section('page-title', 'Detail Cicilan')

@section('content')
    <div class="space-y-6 animate-fade-in-up">
        <div class="flex items-center gap-4">
            <x-button href="{{ route('customer.kredit.index') }}" variant="secondary" icon="arrow-left"
                tag="a">Kembali</x-button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Info Ringkas --}}
            <div class="lg:col-span-2 space-y-6">
                <x-card>
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Informasi Unit & Kredit</h3>
                    </div>
                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-6 mb-4">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Unit Motor</p>
                            <p class="text-base font-bold text-gray-900">{{ $kredit->pengajuan->motor->nama_motor ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Tenor</p>
                            <p class="text-base font-bold text-gray-900">{{ $kredit->pengajuan->jenisCicilan->lama_cicilan }} Bulan</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">DP Terbayar</p>
                            <p class="text-base font-bold text-gray-900 text-emerald-600">Rp {{ number_format($kredit->pengajuan->dp, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Harga Total Unit</p>
                            <p class="text-base font-bold text-gray-900">Rp {{ number_format($kredit->pengajuan->dp + $kredit->pengajuan->harga_kredit, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Status Kredit</p>
                            <p class="text-base font-bold capitalize text-gray-900">{{ $kredit->status_kredit }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-6 border-t border-gray-50 pt-4">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Total Hutang</p>
                            <p class="text-base font-bold text-gray-900">Rp {{ number_format($kredit->pengajuan->harga_kredit, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Angsuran Terbayar</p>
                            <p class="text-base font-bold text-emerald-600">Rp {{ number_format($kredit->pengajuan->harga_kredit - $kredit->sisa_kredit, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Sisa Hutang</p>
                            <p class="text-base font-bold text-rp-navy">Rp {{ number_format($kredit->sisa_kredit, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Total Terbayar</p>
                            <p class="text-base font-bold text-emerald-600 font-black">Rp {{ number_format($kredit->pengajuan->dp + ($kredit->pengajuan->harga_kredit - $kredit->sisa_kredit), 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Angsuran / Bulan</p>
                            <p class="text-base font-bold text-rp-navy">Rp {{ number_format($kredit->pengajuan->cicilan_per_bulan + $kredit->pengajuan->biaya_asuransi_per_bulan, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </x-card>

                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Riwayat Pembayaran</h3>
                        <span class="text-xs font-medium text-gray-500">{{ $kredit->angsuran->count() }} Kali Bayar</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-400 bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-4 font-bold text-center">Ke</th>
                                    <th class="px-6 py-4 font-bold">Tanggal</th>
                                    <th class="px-6 py-4 font-bold text-right">Total Bayar</th>
                                    <th class="px-6 py-4 font-bold">Keterangan</th>
                                    <th class="px-6 py-4 font-bold text-center">Bukti</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($kredit->angsuran as $a)
                                    <tr>
                                        <td class="px-6 py-4 text-center font-bold text-gray-900">{{ $a->angsuran_ke }}</td>
                                        <td class="px-6 py-4">{{ $a->tanggal_bayar?->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp
                                            {{ number_format($a->total_bayar, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-xs">{{ $a->keterangan ?? '-' }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <x-button href="{{ route('customer.angsuran.invoice', $a) }}" 
                                                variant="ghost" size="xs" tag="a" icon="printer"
                                                class="download-invoice text-gray-400 hover:text-rp-navy" 
                                                data-filename="Struk-Angsuran-Ke-{{ $a->angsuran_ke }}.pdf" />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada riwayat
                                            pembayaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>

            {{-- Sidebar Detail --}}
            <div class="space-y-6">
                <x-card class="bg-rp-navy text-white border-none shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        @php
                            $hasPaidThisMonth = $kredit->angsuran()->whereMonth('tanggal_bayar', now()->month)->whereYear('tanggal_bayar', now()->year)->exists();
                        @endphp

                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-sm font-bold text-white/50">Tagihan Bulanan</h3>
                            @if ($hasPaidThisMonth)
                                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 text-xs font-bold rounded-lg border border-emerald-500/30">Terbayar</span>
                            @endif
                        </div>

                        <div class="mb-6">
                            <h2 class="text-3xl font-bold text-white">Rp
                                {{ number_format($kredit->pengajuan->cicilan_per_bulan + $kredit->pengajuan->biaya_asuransi_per_bulan, 0, ',', '.') }}
                            </h2>
                            <p class="text-xs text-white/40 mt-1">
                                {{ $hasPaidThisMonth ? 'Anda sudah membayar untuk bulan ini' : 'Estimasi tagihan per bulan' }}
                            </p>
                        </div>

                        @if ($kredit->status_kredit === 'dicicil')
                            <x-button onclick="RidePay.open({{ $kredit->id }}, {{ $kredit->pengajuan->cicilan_per_bulan + $kredit->pengajuan->biaya_asuransi_per_bulan }})" 
                                class="w-full !bg-white !text-rp-navy hover:!bg-gray-100 shadow-xl shadow-black/20" 
                                size="lg"
                                icon="credit-card">
                                {{ $hasPaidThisMonth ? 'Bayar Angsuran Berikutnya' : 'Bayar Sekarang' }}
                            </x-button>
                        @endif
                    </div>
                    
                    <i data-lucide="shield-check" class="absolute -right-4 -bottom-4 w-32 h-32 text-white/5 rotate-12"></i>
                </x-card>
            </div>
        </div>
    </div>

    @include('customer.kredit.partials.modal-payment', [
        'amount' => $kredit->pengajuan->cicilan_per_bulan + ($kredit->pengajuan->biaya_asuransi_per_bulan ?? 0),
        'isDP' => false
    ])
@endsection
