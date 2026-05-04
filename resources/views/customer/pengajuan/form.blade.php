@extends('layouts.customer')
@section('title', 'Buat Pengajuan Baru')
@section('page-title', 'Buat Pengajuan Kredit')

@section('content')
    <div class="w-full animate-fade-in-up">
        <div class="flex items-center mb-6">
            <x-button href="{{ route('customer.pengajuan.index') }}" variant="secondary" icon="arrow-left" tag="a">
                Kembali
            </x-button>
        </div>

        <form id="form-pengajuan" method="POST" action="{{ route('customer.pengajuan.store') }}" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    {{-- Info Motor --}}
                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="bike" class="w-5 h-5 text-rp-navy"></i> Pilih Unit Motor
                        </h3>
                        <div class="grid grid-cols-1 gap-5">
                            @php
                                $motorOptions = $motors->map(
                                    fn($m) => [
                                        'id' => $m->id,
                                        'nama' =>
                                            $m->nama_motor . ' — Rp ' . number_format($m->harga_jual, 0, ',', '.'),
                                        'harga' => $m->harga_jual,
                                    ],
                                );
                            @endphp
                            <x-select name="id_motor" id="id_motor" label="Motor" :options="$motorOptions" :selected="old('id_motor', $selectedMotorId ?? '')"
                                searchable="true" required="true" placeholder="-- Pilih Motor Impian Anda --" />
                            @error('id_motor')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </x-card>

                    {{-- Kalkulasi --}}
                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="calculator" class="w-5 h-5 text-rp-navy"></i> Kalkulasi Kredit
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-700">Harga Unit (OTR)</label>
                                <input type="number" id="harga_cash" name="harga_cash" value="{{ old('harga_cash') }}"
                                    class="flex w-full px-5 py-4 text-sm font-bold text-gray-500 bg-gray-100 border border-gray-100 rounded-2xl cursor-not-allowed"
                                    readonly>
                            </div>
                            <div>
                                <label class="block mb-2 text-xs font-bold text-gray-700">Down Payment (DP) <span
                                        class="text-red-500">*</span></label>
                                <input type="number" id="dp" name="dp" value="{{ old('dp') }}"
                                    class="flex w-full px-5 py-4 text-sm font-bold text-gray-900 bg-white border border-gray-100 rounded-2xl focus:ring-4 focus:ring-rp-steel/10 focus:border-rp-steel/30 outline-none transition-all @error('dp') border-red-500 @enderror"
                                    placeholder="Masukkan jumlah DP" required>
                                @error('dp')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @php
                                $tenorOptions = $jenisCicilan->map(
                                    fn($c) => ['id' => $c->id, 'nama' => $c->lama_cicilan . ' Bulan'],
                                );
                                $asuransiOptions = $asuransis->map(
                                    fn($a) => ['id' => $a->id, 'nama' => $a->nama_asuransi],
                                );
                            @endphp

                            <x-select name="id_jenis_cicilan" id="id_jenis_cicilan" label="Tenor Cicilan" :options="$tenorOptions"
                                :selected="old('id_jenis_cicilan')" required="true" placeholder="-- Pilih Jangka Waktu --" />

                            <x-select name="id_asuransi" id="id_asuransi" label="Asuransi" :options="$asuransiOptions"
                                :selected="old('id_asuransi')" required="true" placeholder="-- Pilih Asuransi --" />
                        </div>

                        <div id="kredit-summary" class="hidden mt-8 p-6 bg-rp-navy/5 border border-rp-navy/10 rounded-2xl">
                            <p class="text-sm font-bold text-rp-navy text-gray-700 mb-4">Ringkasan Estimasi
                            </p>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400 font-bold">Harga Kredit</p>
                                    <p id="calc-harga-kredit" class="text-sm font-bold text-gray-900">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold">Cicilan/Bln</p>
                                    <p id="calc-cicilan-bulan" class="text-sm font-bold text-gray-900">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold">Asuransi/Bln</p>
                                    <p id="calc-asuransi-bulan" class="text-sm font-bold text-gray-900">—</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold">Total/Bulan</p>
                                    <p id="calc-total-bulan" class="text-base font-bold text-rp-navy">—</p>
                                </div>
                            </div>
                        </div>
                    </x-card>

                    {{-- Upload Dokumen --}}
                    <x-card>
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i data-lucide="upload-cloud" class="w-5 h-5 text-rp-navy"></i> Upload Dokumen Persyaratan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ([['url_ktp', 'Foto KTP', true], ['url_kk', 'Kartu Keluarga', true], ['url_npwp', 'NPWP', false], ['url_slip_gaji', 'Slip Gaji 3 Bulan Terakhir', false], ['url_foto', 'Foto Selfie dengan KTP', false]] as [$field, $label, $required])
                                <x-image-upload name="{{ $field }}" :label="$label" :required="$required" :onlyImage="$field === 'url_foto'" />
                            @endforeach
                        </div>
                    </x-card>
                </div>

                <div class="space-y-6">
                    <x-card>
                        <label class="block mb-4 text-sm font-bold text-gray-700">Keterangan</label>
                        <textarea name="keterangan_status" rows="4"
                            class="rp-textarea"
                            placeholder="Tulis pesan atau catatan tambahan di sini...">{{ old('keterangan_status') }}</textarea>
                    </x-card>

                    <x-button type="submit" icon="send" class="w-full shadow-xl shadow-rp-navy/10" size="lg">
                        Kirim Pengajuan
                    </x-button>
                </div>
            </div>
        </form>
    </div>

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
                        fetch('{{ route('customer.pengajuan.hitung') }}', {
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

                motorInput.addEventListener('change', function() {
                    hargaInput.value = this.dataset.harga || '';
                    calculate();
                });

                [dpInput, tenorInput, asuransiInput].forEach(el => {
                    el.addEventListener('change', calculate);
                    el.addEventListener('keyup', calculate);
                });

                if (motorInput.value) {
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
@endsection
