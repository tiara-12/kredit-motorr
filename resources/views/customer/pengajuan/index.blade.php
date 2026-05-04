@extends('layouts.customer')
@section('title', 'Pengajuan Saya')
@section('page-title', 'Pengajuan Saya')

@section('content')
    <div class="space-y-6 animate-fade-in-up">
        <x-card padding="0">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Riwayat Pengajuan Kredit</h3>
                <x-button href="{{ route('customer.pengajuan.create') }}" icon="plus" size="sm" tag="a">
                    Buat Pengajuan Baru
                </x-button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-400 bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 font-bold">Motor</th>
                            <th class="px-6 py-4 font-bold">Tanggal</th>
                            <th class="px-6 py-4 font-bold">Harga Kredit</th>
                            <th class="px-6 py-4 font-bold">Cicilan/Bln</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pengajuans as $p)
                            @php
                                $variant = match ($p->status_pengajuan) {
                                    'menunggu_konfirmasi' => 'warning',
                                    'diproses' => 'primary',
                                    'diterima' => 'success',
                                    'dibatalkan_pembeli' => 'navy',
                                    'dibatalkan_penjual' => 'danger',
                                    'bermasalah' => 'warning',
                                    default => 'navy',
                                };
                                $label =
                                    \App\Models\PengajuanKredit::statusLabel()[$p->status_pengajuan] ??
                                    $p->status_pengajuan;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($p->motor && $p->motor->foto_1)
                                            <div class="relative w-12 h-10 group cursor-pointer"
                                                onclick="openImagePreview('{{ Storage::url($p->motor->foto_1) }}')">
                                                <img src="{{ Storage::url($p->motor->foto_1) }}"
                                                    class="previewable w-full h-full object-cover rounded-lg transition-all"
                                                    data-label="{{ $p->motor->nama_motor }}" />
                                                <div
                                                    class="absolute inset-0 bg-rp-navy/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">
                                                    <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div
                                                class="w-12 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                                <i data-lucide="bike" class="w-5 h-5"></i>
                                            </div>
                                        @endif
                                        <span class="font-bold text-gray-900">{{ $p->motor->nama_motor ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">{{ $p->tanggal_pengajuan?->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-bold text-gray-900">Rp
                                    {{ number_format($p->harga_kredit, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">Rp
                                    {{ number_format($p->cicilan_per_bulan + $p->biaya_asuransi_per_bulan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$variant" size="xs">{{ $label }}</x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-button 
                                        href="{{ route('customer.pengajuan.show', $p->id) }}" 
                                        variant="{{ ($p->status_pengajuan === 'diproses' && !$p->kredit) ? 'primary' : 'secondary' }}"
                                        size="xs" 
                                        tag="a" 
                                        icon="{{ ($p->status_pengajuan === 'diproses' && !$p->kredit) ? 'credit-card' : 'eye' }}">
                                        {{ ($p->status_pengajuan === 'diproses' && !$p->kredit) ? 'Detail & Bayar DP' : 'Detail' }}
                                    </x-button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <i data-lucide="inbox" class="w-12 h-12 text-gray-200 mx-auto mb-3"></i>
                                    <p class="text-gray-500">Anda belum memiliki riwayat pengajuan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($pengajuans->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </x-card>
    </div>
@endsection
