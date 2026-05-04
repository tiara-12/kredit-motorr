@extends('layouts.app')
@section('title', 'Laporan Pembayaran')
@section('page-title', 'Laporan Pembayaran')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    {{-- Header Actions & Filters --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-4 bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Periode:</label>
                <input type="text" name="start_date" value="{{ request('start_date') }}" class="rp-datepicker rp-input py-2 px-4 text-xs w-44" placeholder="Dari Tanggal">
                <span class="text-gray-300 font-bold">-</span>
                <input type="text" name="end_date" value="{{ request('end_date') }}" class="rp-datepicker rp-input py-2 px-4 text-xs w-44" placeholder="Sampai Tanggal">
            </div>
            <x-button type="submit" variant="primary" size="sm" class="py-2 px-8">
                Filter
            </x-button>
            @if(request('start_date') || request('end_date'))
                <a href="{{ route('admin.report.payment') }}" class="text-xs text-red-500 hover:text-red-600 transition-colors font-bold">Hapus Filter</a>
            @endif
        </form>

        <button 
            data-url="{{ route('admin.report.payment.pdf', request()->all()) }}" 
            data-count="{{ $payments->total() }}"
            class="download-report inline-flex items-center gap-2 px-4 py-2 bg-rp-navy text-white text-sm font-bold rounded-xl hover:bg-rp-navy/90 transition-all shadow-lg shadow-rp-navy/20 disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="file-down" class="w-4 h-4"></i>
            Unduh PDF
        </button>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Payment Methods Card --}}
        <x-card title="Statistik Metode Pembayaran">
            @if($favoriteMethods->count() > 0)
                <div class="h-64 flex items-center justify-center">
                    <canvas id="methodsChart"
                        data-labels="{{ json_encode($favoriteMethods->pluck('metode_pembayaran')) }}"
                        data-values="{{ json_encode($favoriteMethods->pluck('total')) }}">
                    </canvas>
                </div>
            @else
                <div class="h-64 flex flex-col items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <i data-lucide="pie-chart" class="w-12 h-12 mb-3 opacity-20"></i>
                    <p class="text-sm font-bold uppercase tracking-widest opacity-50">Data Tidak Tersedia</p>
                </div>
            @endif
        </x-card>

        {{-- Revenue Trend Chart --}}
        <div class="md:col-span-2">
            <x-card title="Tren Pendapatan (Mingguan)">
                @if($revenueTrend->count() > 0)
                    <div class="h-64">
                        <canvas id="revenueTrendChart"
                            data-labels="{{ json_encode($revenueTrend->reverse()->pluck('week')) }}"
                            data-values="{{ json_encode($revenueTrend->reverse()->pluck('total')) }}">
                        </canvas>
                    </div>
                @else
                    <div class="h-64 flex flex-col items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <i data-lucide="line-chart" class="w-12 h-12 mb-3 opacity-20"></i>
                        <p class="text-sm font-bold uppercase tracking-widest opacity-50">Tren pendapatan belum tersedia</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    {{-- Payment List --}}
    <x-card padding="0" title="Daftar Pembayaran Terbaru">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 font-extrabold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Kontrak & Pelanggan</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4 text-right">Total Bayar</th>
                        <th class="px-6 py-4 text-center">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $p)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $p->kredit->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</div>
                                <div class="text-[10px] text-gray-400 font-medium font-mono">#{{ $p->id_kredit }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-700">{{ $p->metodePembayaran->metode_pembayaran ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-bold text-green-600">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                {{ $p->tanggal_bayar?->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i data-lucide="receipt-text" class="w-12 h-12 mb-3 opacity-20"></i>
                                    <p class="font-bold uppercase tracking-widest opacity-50">Tidak ada riwayat pembayaran untuk periode ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
                {{ $payments->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
