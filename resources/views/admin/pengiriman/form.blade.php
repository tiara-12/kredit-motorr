@extends('layouts.app')
@section('title', 'Buat Pengiriman')
@section('page-title', 'Buat Data Pengiriman')


@section('content')
    <div class="w-full animate-fade-in-up">
        <x-card>
            <div class="mb-8 p-6 bg-gray-50 border border-gray-100 rounded-2xl">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Target Pengiriman</p>
                <h4 class="text-xl font-extrabold text-rp-navy">{{ $kredit->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</h4>
                <div class="flex items-center gap-2 mt-3 text-sm font-medium text-gray-600">
                    <i data-lucide="bike" class="w-4 h-4 text-rp-navy/40"></i>
                    <span>{{ $kredit->pengajuan->motor->nama_motor ?? '-' }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.pengiriman.store', $kredit) }}" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">No. Invoice <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="no_invoice"
                            value="{{ 'INV-' . date('Ymd') . '-' . str_pad($kredit->id, 3, '0', STR_PAD_LEFT) }}"
                            class="rp-input"
                            required>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Tanggal Kirim <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                <i data-lucide="calendar" class="w-4 h-4 text-gray-500"></i>
                            </div>
                            <input type="text" name="tanggal_kirim"
                                value="{{ now()->format('Y-m-d') }}"
                                class="rp-datepicker rp-input ps-10"
                                placeholder="Pilih Tanggal" required>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <x-select 
                            name="id_user_kurir" 
                            label="Pilih Kurir Pengirim" 
                            placeholder="-- Cari & Pilih Kurir Tersedia --"
                            :options="$kurirs->map(fn($k) => ['value' => $k->id, 'label' => $k->name])"
                            :searchable="true"
                            :required="true"
                        />
                        <p class="mt-2 text-[10px] text-gray-400 font-medium">* Kurir yang dipilih akan dapat mengelola status pengiriman ini melalui portal mereka.</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-bold text-gray-700">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            class="rp-textarea"
                            placeholder="Catatan pengiriman..."></textarea>
                    </div>
                </div>

                <div class="flex gap-4 pt-4 border-t border-gray-100 ">
                    <x-button type="submit" icon="truck" size="lg">
                        Buat Pengiriman
                    </x-button>
                    <x-button href="{{ route('admin.kredit.show', $kredit) }}" variant="secondary" size="lg"
                        tag="a">
                        Batal
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
