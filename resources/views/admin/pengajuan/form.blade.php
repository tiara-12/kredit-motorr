@extends('layouts.app')
@section('title', isset($pengajuan) ? 'Edit Pengajuan' : 'Pengajuan Baru')
@section('page-title', isset($pengajuan) ? 'Edit Pengajuan' : 'Pengajuan Kredit Baru')

@section('content')
    <div class="w-full animate-fade-in-up">
        <div class="flex items-center mb-6">
            <x-button href="{{ route('admin.pengajuan.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
        </div>

        <form id="form-pengajuan" method="POST"
            action="{{ isset($pengajuan) ? route('admin.pengajuan.update', $pengajuan) : route('admin.pengajuan.store') }}"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if (isset($pengajuan))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    {{-- Info Dasar --}}
                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="info" class="w-5 h-5 text-rp-navy"></i> Informasi Pengajuan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Tanggal Pengajuan <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                        <i data-lucide="calendar" class="w-4 h-4 text-gray-500"></i>
                                    </div>
                                    <input type="text" name="tanggal_pengajuan"
                                        value="{{ old('tanggal_pengajuan', isset($pengajuan) ? $pengajuan->tanggal_pengajuan?->format('Y-m-d') : now()->format('Y-m-d')) }}"
                                        class="rp-datepicker rp-input ps-10"
                                        placeholder="Pilih Tanggal" required>
                                </div>
                            </div>
                            @php
                                $pelangganOptions = $pelanggans->map(
                                    fn($pl) => ['id' => $pl->id, 'nama' => $pl->nama_pelanggan],
                                );
                                $motorOptions = $motors->map(
                                    fn($m) => [
                                        'id' => $m->id,
                                        'nama' =>
                                            $m->nama_motor .
                                            ' — Rp ' .
                                            number_format($m->harga_jual, 0, ',', '.') .
                                            ' (Stok: ' .
                                            $m->stok .
                                            ')',
                                        'harga' => $m->harga_jual,
                                    ],
                                );
                            @endphp
                            <x-select name="id_pelanggan" id="id_pelanggan" label="Pelanggan" :options="$pelangganOptions"
                                :selected="old('id_pelanggan', $pengajuan->id_pelanggan ?? '')" searchable="true" required="true" placeholder="-- Pilih Pelanggan --" />
                            @error('id_pelanggan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="md:col-span-2">
                                <x-select name="id_motor" id="id_motor" label="Motor" :options="$motorOptions" :selected="old('id_motor', $pengajuan->id_motor ?? '')"
                                    searchable="true" required="true" placeholder="-- Pilih Motor --" />
                                @error('id_motor')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </x-card>

                    {{-- Harga & Cicilan --}}
                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="calculator" class="w-5 h-5 text-rp-navy"></i> Kalkulasi Kredit
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-700">Harga Cash (OTR) <span
                                        class="text-red-500">*</span></label>
                                <input type="number" id="harga_cash" name="harga_cash"
                                    value="{{ old('harga_cash', $pengajuan->harga_cash ?? '') }}"
                                    class="flex w-full px-5 py-4 text-sm font-bold text-gray-900 bg-white border border-gray-100 rounded-2xl focus:ring-4 focus:ring-rp-steel/10 focus:border-rp-steel/30 outline-none transition-all @error('harga_cash') border-red-500 @enderror"
                                    placeholder="26500000" required>
                                @error('harga_cash')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-700">Down Payment (DP) <span
                                        class="text-red-500">*</span></label>
                                <input type="number" id="dp" name="dp"
                                    value="{{ old('dp', $pengajuan->dp ?? '') }}"
                                    class="flex w-full px-5 py-4 text-sm font-bold text-gray-900 bg-white border border-gray-100 rounded-2xl focus:ring-4 focus:ring-rp-steel/10 focus:border-rp-steel/30 outline-none transition-all @error('dp') border-red-500 @enderror"
                                    placeholder="5000000" required>
                                @error('dp')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @php
                                $tenorOptions = $jenisCicilan->map(
                                    fn($c) => [
                                        'id' => $c->id,
                                        'nama' => $c->lama_cicilan . ' Bulan (margin ' . $c->margin_kredit . '%)',
                                    ],
                                );
                                $asuransiOptions = $asuransis->map(
                                    fn($a) => [
                                        'id' => $a->id,
                                        'nama' => $a->nama_asuransi . ' (' . $a->margin_asuransi . '%)',
                                    ],
                                );
                            @endphp

                            <x-select name="id_jenis_cicilan" id="id_jenis_cicilan" label="Tenor Cicilan" :options="$tenorOptions"
                                :selected="old('id_jenis_cicilan', $pengajuan->id_jenis_cicilan ?? '')" required="true" placeholder="-- Pilih Tenor --" />

                            <x-select name="id_asuransi" id="id_asuransi" label="Asuransi" :options="$asuransiOptions"
                                :selected="old('id_asuransi', $pengajuan->id_asuransi ?? '')" required="true" placeholder="-- Pilih Asuransi --" />
                        </div>

                        {{-- Summary Results --}}
                        <div id="kredit-summary"
                            class="{{ old('harga_cash') ? '' : 'hidden' }} mt-8 p-6 bg-rp-steel/10 border-rp-steel/20 transition-all rounded-2xl ">
                            <p class="text-sm font-bold text-rp-steel transition-all text-gray-700 mb-4">
                                Estimasi Kredit
                            </p>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 font-bold">Total Harga</p>
                                    <p id="calc-harga-kredit" class="text-sm font-bold text-gray-900 ">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-bold">Cicilan/Bln</p>
                                    <p id="calc-cicilan-bulan" class="text-sm font-bold text-rp-navy">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-bold">Asuransi/Bln</p>
                                    <p id="calc-asuransi-bulan" class="text-sm font-bold text-gray-900 ">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-bold">Total/Bulan</p>
                                    <p id="calc-total-bulan" class="text-base font-extrabold text-emerald-600">—</p>
                                </div>
                            </div>
                        </div>
                    </x-card>

                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="paperclip" class="w-5 h-5 text-rp-navy"></i> Upload Dokumen
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ([['url_ktp', 'KTP'], ['url_kk', 'Kartu Keluarga'], ['url_npwp', 'NPWP'], ['url_slip_gaji', 'Slip Gaji'], ['url_foto', 'Foto Selfie']] as [$field, $label])
                                <x-image-upload name="{{ $field }}" :label="$label" :value="$pengajuan->$field ?? null" :onlyImage="$field === 'url_foto'" />
                            @endforeach
                        </div>
                    </x-card>
                </div>

                <div class="space-y-6">
                    <x-card>
                        <label class="block mb-4 text-sm font-semibold text-gray-900 ">Keterangan Tambahan</label>
                        <textarea name="keterangan_status" rows="4"
                            class="rp-textarea"
                            placeholder="Catatan tambahan...">{{ old('keterangan_status', $pengajuan->keterangan_status ?? '') }}</textarea>
                    </x-card>

                    <x-button type="submit" icon="save" class="w-full" size="lg">
                        {{ isset($pengajuan) ? 'Simpan Perubahan' : 'Buat Pengajuan' }}
                    </x-button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const motorInput = document.getElementById('input-id_motor');
            const hargaInput = document.getElementById('harga_cash');
            const dpInput = document.getElementById('dp');
            const tenorInput = document.getElementById('input-id_jenis_cicilan');
            const asuransiInput = document.getElementById('input-id_asuransi');
            const summaryDiv = document.getElementById('kredit-summary');

            function calculate() {
                const harga = hargaInput.value;
                const dp = dpInput.value;
                const tenor = tenorInput.value;
                const asuransi = asuransiInput.value;

                if (harga && dp && tenor && asuransi) {
                    fetch('{{ route('admin.pengajuan.hitung') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                harga_cash: harga,
                                dp: dp,
                                id_jenis_cicilan: tenor,
                                id_asuransi: asuransi
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            summaryDiv.classList.remove('hidden');
                            document.getElementById('calc-harga-kredit').textContent = 'Rp ' + new Intl
                                .NumberFormat('id-ID').format(data.harga_kredit);
                            document.getElementById('calc-cicilan-bulan').textContent = 'Rp ' + new Intl
                                .NumberFormat('id-ID').format(data.cicilan_per_bulan);
                            document.getElementById('calc-asuransi-bulan').textContent = 'Rp ' + new Intl
                                .NumberFormat('id-ID').format(data.biaya_asuransi_per_bulan);
                            document.getElementById('calc-total-bulan').textContent = 'Rp ' + new Intl
                                .NumberFormat('id-ID').format(data.total_per_bulan);
                        });
                }
            }

            if (motorInput) {
                motorInput.addEventListener('change', function() {
                    hargaInput.value = this.dataset.harga || '';
                    calculate();
                });
            }

            [hargaInput, dpInput, tenorInput, asuransiInput].forEach(el => {
                if (el) {
                    el.addEventListener('change', calculate);
                    el.addEventListener('keyup', calculate);
                }
            });

            if (motorInput && motorInput.value) {
                const initialBtn = document.querySelector(
                    `#container-id_motor .option-item[onclick*="'${motorInput.value}'"]`);
                if (initialBtn) {
                    hargaInput.value = initialBtn.dataset.harga || '';
                }
                calculate();
            }
        });
    </script>
@endpush
