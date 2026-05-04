@extends('layouts.app')
@section('title', 'Laporan Order')
@section('page-title', 'Laporan Order')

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
                <a href="{{ route('admin.report.order') }}" class="text-xs text-red-500 hover:text-red-600 transition-colors font-bold">Hapus Filter</a>
            @endif
        </form>

        <button 
            data-url="{{ route('admin.report.order.pdf', request()->all()) }}" 
            data-count="{{ $orders->total() }}"
            class="download-report inline-flex items-center gap-2 px-4 py-2 bg-rp-navy text-white text-sm font-bold rounded-xl hover:bg-rp-navy/90 transition-all shadow-lg shadow-rp-navy/20 disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="file-down" class="w-4 h-4"></i>
            Unduh PDF
        </button>
    </div>

    {{-- Hero Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Top Motors Card --}}
        <x-card class="bg-rp-navy text-white border-none min-h-[160px] flex flex-col justify-center">
            <h3 class="text-xs font-bold text-white/50 uppercase tracking-widest mb-4">Top Motor</h3>
            @if($topMotors->count() > 0)
                <p class="text-white/60 text-xs font-medium uppercase tracking-widest">Paling Laris</p>
                <h2 class="text-2xl font-extrabold mt-1 text-white">{{ $topMotors->first()->nama_motor }}</h2>
            @else
                <div class="flex flex-col items-center justify-center text-center py-4">
                    <p class="text-white/40 text-sm font-bold italic">Belum ada data penjualan</p>
                </div>
            @endif
        </x-card>

        {{-- Average Transaction Card --}}
        <x-card class="bg-rp-navy text-white border-none min-h-[160px] flex flex-col justify-center">
            <h3 class="text-xs font-bold text-white/50 uppercase tracking-widest mb-4">Rata-rata Transaksi</h3>
            @if($avgTransaction > 0)
                <p class="text-white/60 text-xs font-medium uppercase tracking-widest">Nilai Per Order</p>
                <h2 class="text-2xl font-extrabold mt-1 text-white">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</h2>
            @else
                <div class="flex flex-col items-center justify-center text-center py-4">
                    <p class="text-white/40 text-sm font-bold italic">Belum ada transaksi</p>
                </div>
            @endif
        </x-card>
    </div>

    {{-- Visual Analysis --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Top 3 Motors Chart --}}
        <div class="md:col-span-2">
            <x-card title="Top 3 Motor Terlaris">
                @if($topMotors->count() > 0)
                    <div class="h-64">
                        <canvas id="topMotorsChart" 
                            data-labels="{{ json_encode($topMotors->pluck('nama_motor')) }}"
                            data-values="{{ json_encode($topMotors->pluck('total_sales')) }}">
                        </canvas>
                    </div>
                @else
                    <div class="h-64 flex flex-col items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <i data-lucide="package-search" class="w-12 h-12 mb-3 opacity-20"></i>
                        <p class="text-sm font-bold uppercase tracking-widest opacity-50">Data Tidak Tersedia</p>
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Status Distribution --}}
        <x-card title="Distribusi Status Order">
            @if($statusDistribution->count() > 0)
                <div class="h-64">
                    <canvas id="statusChart"
                        data-labels="{{ json_encode($statusDistribution->pluck('status_pengajuan')) }}"
                        data-values="{{ json_encode($statusDistribution->pluck('total')) }}">
                    </canvas>
                </div>
            @else
                <div class="h-64 flex flex-col items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <i data-lucide="pie-chart" class="w-12 h-12 mb-3 opacity-20"></i>
                    <p class="text-sm font-bold uppercase tracking-widest opacity-50">Belum ada data</p>
                </div>
            @endif
        </x-card>
    </div>

    {{-- Order List --}}
    <x-card padding="0" title="Daftar Semua Order">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 font-extrabold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Motor</th>
                        <th class="px-6 py-4 text-right">Harga Cash</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $o)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $o->pelanggan->nama_pelanggan ?? '-' }}</div>
                                <div class="text-[10px] text-gray-400 font-medium">ID #{{ $o->id }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-700">{{ $o->motor->nama_motor ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">Rp {{ number_format($o->harga_cash, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center">
                                    @php
                                        $statusClasses = match($o->status_pengajuan) {
                                            'diterima' => 'bg-green-100 text-green-600 border-green-200',
                                            'diproses' => 'bg-blue-100 text-blue-600 border-blue-200',
                                            'dikirim' => 'bg-indigo-100 text-indigo-600 border-indigo-200',
                                            'ditolak' => 'bg-red-100 text-red-600 border-red-200',
                                            'menunggu_konfirmasi' => 'bg-amber-100 text-amber-600 border-amber-200',
                                            default => 'bg-gray-100 text-gray-500 border-gray-200'
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClasses }}">
                                        {{ str_replace('_', ' ', $o->status_pengajuan) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                {{ $o->tanggal_pengajuan?->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i data-lucide="inbox" class="w-12 h-12 mb-3 opacity-20"></i>
                                    <p class="font-bold uppercase tracking-widest opacity-50">Data order kosong untuk periode ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
                {{ $orders->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
