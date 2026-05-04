@extends('layouts.app')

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
                <a href="{{ route('admin.report.kredit') }}" class="text-xs text-red-500 hover:text-red-600 transition-colors font-bold">Hapus Filter</a>
            @endif
        </form>

        <button 
            data-url="{{ route('admin.report.kredit.pdf', request()->all()) }}" 
            data-count="{{ $kredits->total() }}"
            class="download-report inline-flex items-center gap-2 px-4 py-2 bg-rp-navy text-white text-sm font-bold rounded-xl hover:bg-rp-navy/90 transition-all shadow-lg shadow-rp-navy/20 disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="file-down" class="w-4 h-4"></i>
            Unduh PDF
        </button>
    </div>

    {{-- Hero Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Popular Tenor --}}
        <x-card class="bg-rp-navy text-white border-none min-h-[160px] flex flex-col justify-center">
            <h3 class="text-xs font-bold text-white/50 uppercase tracking-widest mb-4">Tenor Terpopuler</h3>
            @if($popularTenor)
                <p class="text-white/60 text-xs font-medium uppercase tracking-widest">Berdasarkan volume pengajuan tertinggi</p>
                <h2 class="text-2xl font-extrabold mt-1 text-white">{{ $popularTenor->lama_cicilan }} Bulan</h2>
            @else
                <div class="flex flex-col items-center justify-center text-center py-4">
                    <p class="text-white/40 text-sm font-bold italic">Data tenor belum tersedia</p>
                </div>
            @endif
        </x-card>

        {{-- Active Credit Ratio --}}
        <x-card class="bg-rp-navy text-white border-none min-h-[160px] flex flex-col justify-center">
            <h3 class="text-xs font-bold text-white/50 uppercase tracking-widest mb-4">Rasio Kredit Aktif</h3>
            @php 
                $totalKredit = array_sum($ratio);
                $activePct = $totalKredit > 0 ? (($ratio['dicicil'] ?? 0) / $totalKredit) * 100 : 0;
            @endphp
            @if($totalKredit > 0)
                <p class="text-white/60 text-xs font-medium uppercase tracking-widest">Persentase Unit Dicicil</p>
                <h2 class="text-2xl font-extrabold mt-1 text-white">{{ number_format($activePct, 1) }}%</h2>
            @else
                <div class="flex flex-col items-center justify-center text-center py-4">
                    <p class="text-white/40 text-sm font-bold italic">Belum ada data kredit</p>
                </div>
            @endif
        </x-card>
    </div>

    {{-- Analysis --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Credit Status Ratio --}}
        <x-card title="Rasio Status Kredit">
            @if(array_sum($ratio) > 0)
                <div class="h-64">
                    <canvas id="creditRatioChart"
                        data-labels="{{ json_encode(array_keys($ratio)) }}"
                        data-values="{{ json_encode(array_values($ratio)) }}">
                    </canvas>
                </div>
            @else
                <div class="h-64 flex flex-col items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <i data-lucide="donut" class="w-12 h-12 mb-3 opacity-20"></i>
                    <p class="text-sm font-bold uppercase tracking-widest opacity-50">Data Rasio Kosong</p>
                </div>
            @endif
        </x-card>

        {{-- Credit Performance List --}}
        <div class="md:col-span-2">
            <x-card padding="0" title="Analisa Progress Pelunasan">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 font-extrabold border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4">ID Pelanggan</th>
                                <th class="px-6 py-4 text-right">Sisa Kredit</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4">Progress</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($kredits as $k)
                                @php
                                    $hargaKredit = $k->pengajuan->harga_kredit ?? 1;
                                    $progress = (($hargaKredit - $k->sisa_kredit) / max($hargaKredit, 1)) * 100;
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">{{ $k->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</div>
                                        <div class="text-[10px] text-gray-400 font-medium">#{{ $k->id_pengajuan }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900 text-right">Rp {{ number_format($k->sisa_kredit, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $k->status_kredit == 'lunas' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                            {{ $k->status_kredit }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-rp-navy transition-all duration-500" style="width: {{ $progress }}%"></div>
                                            </div>
                                            <span class="text-[10px] font-bold text-gray-400 w-8">{{ round($progress) }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <i data-lucide="layers" class="w-12 h-12 mb-3 opacity-20"></i>
                                            <p class="font-bold uppercase tracking-widest opacity-50">Belum ada progress kredit terdaftar</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($kredits->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
                        {{ $kredits->links() }}
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</div>
@endsection
