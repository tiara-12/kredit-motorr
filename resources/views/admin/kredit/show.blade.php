@extends('layouts.app')
@section('title', 'Detail Kredit')
@section('page-title', 'Detail Kredit')

@section('content')
    @php
        $total = $kredit->pengajuan->harga_kredit ?? 0;
        $sudah = $total - $kredit->sisa_kredit;
        $pct = $total > 0 ? min(100, round(($sudah / $total) * 100)) : 0;
        $tenor = $kredit->pengajuan->jenisCicilan->lama_cicilan ?? 1;

        $colors = [
            'dicicil' => 'bg-blue-100 text-blue-800',
            'macet' => 'bg-red-100 text-red-800',
            'lunas' => 'bg-emerald-100 text-emerald-800',
        ];
        $badgeClass = $colors[$kredit->status_kredit] ?? 'bg-gray-100 text-gray-800';
    @endphp

    <div class="w-full space-y-6 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <x-button href="{{ route('admin.kredit.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-700 font-bold">Status:</span>
                <x-badge :variant="$kredit->status_kredit === 'dicicil' ? 'primary' : ($kredit->status_kredit === 'macet' ? 'danger' : 'success')" size="md">
                    {{ ucfirst($kredit->status_kredit) }}
                </x-badge>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                {{-- Progress & Stats --}}
                <x-card>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-bold text-gray-900 ">Progress Pembayaran</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Ringkasan angsuran yang telah berjalan</p>
                        </div>
                        <span class="text-3xl font-extrabold text-rp-navy">{{ $pct }}%</span>
                    </div>

                    <x-progress :value="$pct" color="steel" />

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
                        <x-stat label="Sudah Dibayar" :value="'Rp ' . number_format($sudah, 0, ',', '.')" variant="steel" />
                        <x-stat label="Sisa Kredit" :value="'Rp ' . number_format($kredit->sisa_kredit, 0, ',', '.')" variant="danger" />
                        <x-stat label="Tenor Angsuran" :value="$kredit->angsuran->count() . ' / ' . $tenor" />
                    </div>
                </x-card>

                {{-- Riwayat Angsuran --}}
                <x-card padding="0">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900 ">Riwayat Angsuran</h3>
                        @if (!auth()->user()->isCeo() && $kredit->status_kredit !== 'lunas')
                            <x-button data-modal-target="modal-angsuran" data-modal-toggle="modal-angsuran" icon="plus"
                                size="xs">
                                Catat Manual
                            </x-button>
                        @endif
                    </div>
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 ">
                            <thead class="text-xs text-gray-700 bg-gray-50/50 ">
                                <tr>
                                    <th class="px-6 py-3">Ke-</th>
                                    <th class="px-6 py-3">Tanggal Bayar</th>
                                    <th class="px-6 py-3">Jumlah</th>
                                    <th class="px-6 py-3">Keterangan</th>
                                    @if (!auth()->user()->isCeo())
                                        <th class="px-6 py-3 text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 ">
                                @forelse($kredit->angsuran->sortBy('angsuran_ke') as $a)
                                    <tr class="bg-white hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <x-badge variant="primary" size="xs">
                                                {{ $a->angsuran_ke }}
                                            </x-badge>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $a->tanggal_bayar?->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 ">
                                            Rp {{ number_format($a->total_bayar, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-400 italic">{{ $a->keterangan ?? '-' }}</td>
                                        @if (!auth()->user()->isCeo())
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <x-button href="{{ route('admin.angsuran.invoice', $a) }}" 
                                                        variant="ghost" size="xs" tag="a" icon="printer"
                                                        class="download-invoice text-gray-400 hover:text-rp-navy"
                                                        data-filename="Struk-Angsuran-Ke-{{ $a->angsuran_ke }}.pdf" />
                                                    <form method="POST"
                                                        action="{{ route('admin.angsuran.destroy', [$kredit, $a]) }}"
                                                        class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" data-confirm="Hapus angsuran ini?"
                                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @else
                                            <td class="px-6 py-4 text-center">
                                                <x-button href="{{ route('admin.angsuran.invoice', $a) }}" 
                                                    variant="ghost" size="xs" tag="a" icon="printer"
                                                    class="download-invoice text-gray-400 hover:text-rp-navy"
                                                    data-filename="Struk-Angsuran-Ke-{{ $a->angsuran_ke }}.pdf" />
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">Belum ada
                                            riwayat pembayaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-card>

                {{-- Pengiriman --}}
                <x-card>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="truck" class="w-5 h-5 text-rp-navy"></i> Informasi Pengiriman
                        </h3>
                        @if (!auth()->user()->isCeo() && !$kredit->pengiriman)
                            <x-button href="{{ route('admin.pengiriman.create', $kredit) }}" icon="plus" size="xs"
                                tag="a">
                                Buat Pengiriman
                            </x-button>
                        @endif
                    </div>

                    @if ($kredit->pengiriman)
                        @php $pg = $kredit->pengiriman; @endphp
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            @foreach ([['No. Invoice', $pg->no_invoice], ['Kurir', $pg->nama_kurir], ['Tanggal Kirim', $pg->tanggal_kirim?->format('d M Y') ?? '-'], ['Status', $pg->status_kirim === 'tiba' ? 'Sudah Tiba' : 'Dalam Proses']] as [$k, $v])
                                <div>
                                    <p class="text-xs font-bold text-gray-700 mb-1">
                                        {{ $k }}</p>
                                    <p class="text-sm font-bold text-gray-900 ">{{ $v }}</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100 ">
                            <a href="{{ route('admin.pengiriman.show', $pg) }}"
                                class="text-xs font-bold text-rp-navy hover:underline inline-flex items-center">
                                Lihat Detail Pengiriman <i data-lucide="arrow-right" class="ms-1 w-3 h-3"></i>
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8 bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl ">
                            <p class="text-sm text-gray-400 italic">Belum ada data pengiriman untuk kredit ini</p>
                        </div>
                    @endif
                </x-card>
            </div>

            {{-- Sidebar Action --}}
            <div class="space-y-6">
                <x-card>
                    <p class="text-xs font-bold text-gray-700 mb-4">Detail Kontrak</p>
                    <div class="w-full space-y-4">
                        @foreach ([['Pelanggan', $kredit->pengajuan->pelanggan->nama_pelanggan ?? '-'], ['Motor', $kredit->pengajuan->motor->nama_motor ?? '-'], ['Angsuran/Bln', 'Rp ' . number_format($kredit->pengajuan->cicilan_per_bulan + ($kredit->pengajuan->biaya_asuransi_per_bulan ?? 0), 0, ',', '.')], ['Mulai', $kredit->tanggal_mulai?->format('d M Y') ?? '-'], ['Selesai', $kredit->tanggal_selesai?->format('d M Y') ?? '-']] as [$k, $v])
                            <div
                                class="flex justify-between items-start gap-4 pb-3 border-b border-gray-50 last:border-0 last:pb-0 ">
                                <p class="text-xs text-gray-500 ">{{ $k }}</p>
                                <p class="text-xs font-bold text-gray-900 text-right">{{ $v }}</p>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            </div>
        </div>
    </div>

    {{-- Modal Angsuran Manual --}}
    <x-modal id="modal-angsuran" title="Catat Angsuran Manual" size="sm">
        <form action="{{ route('admin.angsuran.store', $kredit) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Tanggal Bayar <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-500"></i>
                    </div>
                    <input type="text" name="tanggal_bayar"
                        value="{{ now()->format('Y-m-d') }}"
                        class="rp-datepicker rp-input ps-10"
                        placeholder="Pilih Tanggal" required>
                </div>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Jumlah Bayar (Rp)</label>
                <input type="number" name="total_bayar"
                    value="{{ round($kredit->pengajuan->cicilan_per_bulan + ($kredit->pengajuan->biaya_asuransi_per_bulan ?? 0)) }}"
                    class="rp-input" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Keterangan</label>
                <input type="text" name="keterangan" class="rp-input" placeholder="Misal: Bayar tunai di kantor">
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan Angsuran</x-button>
            </div>
        </form>
    </x-modal>
@endsection
