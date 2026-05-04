@extends('layouts.customer')
@section('title', 'Instruksi Pembayaran')
@section('page-title', 'Pembayaran Digital')

@section('content')
    <div class="max-w-xl mx-auto animate-fade-in-up">
        <x-card>
            <div class="text-center mb-8 border-b border-gray-50 pb-6">
                <p class="text-gray-400 text-[10px] uppercase font-bold tracking-widest mb-1">Order ID</p>
                <p class="font-bold text-gray-900 text-sm">{{ $order_id }}</p>
            </div>

            <div id="payment-details-container">
                @if ($is_paid)
                    <div class="text-center py-6 animate-fade-in">
                        <div
                            class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-100 text-green-600 mb-8">
                            <i data-lucide="check-circle" class="w-12 h-12"></i>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 mb-3">Terima Kasih!</h3>
                        <p class="text-gray-500 font-medium">Pembayaran Anda sebesar <span class="text-rp-navy font-bold">Rp
                                {{ number_format($data['gross_amount'], 0, ',', '.') }}</span> telah kami terima.</p>
                        <div class="mt-12">
                            <a href="{{ route('customer.kredit.show', $kredit->id) }}"
                                class="block w-full py-4 bg-rp-navy text-white rounded-2xl text-sm font-bold shadow-lg shadow-rp-navy/10 transition-all text-center">
                                Lihat Detail Cicilan
                            </a>
                        </div>
                    </div>
                @else
                    @php
                        $logoUrl = $logo ?? "/images/payments/" . strtolower($method) . ".svg";
                        $uMethod = strtoupper($method);
                    @endphp

                    @if (str_contains($uMethod, 'BCA') || str_contains($uMethod, 'BRI') || str_contains($uMethod, 'BNI'))
                        @php
                            $va = $data['va_numbers'][0] ?? null;
                            $num = $va['va_number'] ?? null;
                        @endphp
                        <div class="bg-gray-50 border-2 border-gray-100 rounded-2xl p-10 text-center relative">
                            <div class="flex flex-col items-center gap-8">
                                <img src="{{ $logoUrl }}" class="h-10 object-contain mb-2">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 mb-3 uppercase tracking-widest">Virtual
                                        Account
                                        {{ $uMethod }}</p>
                                    <p
                                        class="text-3xl font-black tracking-tighter text-rp-navy whitespace-nowrap overflow-hidden text-ellipsis px-2">
                                        {{ $num ?? 'DATA TIDAK TERSEDIA' }}</p>
                                </div>
                                <button id="copy-va" type="button"
                                    onclick="RidePay.copyToClipboard('{{ $num }}', 'copy-va')"
                                    class="flex items-center gap-3 px-8 py-3 bg-white border border-gray-200 rounded-2xl text-gray-600 hover:text-rp-navy hover:border-rp-navy transition-all shadow-md active:scale-95">
                                    <i data-lucide="copy" class="w-5 h-5"></i>
                                    <span class="text-sm font-bold">Salin VA</span>
                                </button>
                            </div>
                        </div>
                    @elseif(str_contains($uMethod, 'MANDIRI'))
                        @php
                            $biller = $data['biller_code'] ?? null;
                            $billKey = $data['bill_key'] ?? null;
                        @endphp
                        <div class="bg-gray-50 border-2 border-gray-100 rounded-2xl p-10 text-center">
                            <img src="{{ $logoUrl }}" class="h-10 object-contain mx-auto mb-10">
                            <div class="grid grid-cols-1 gap-8">
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-2">Biller
                                        Code</p>
                                    <div class="flex items-center justify-center gap-4">
                                        <p class="text-2xl font-black text-rp-navy tracking-tight">{{ $biller }}</p>
                                        <button id="copy-biller" type="button"
                                            onclick="RidePay.copyToClipboard('{{ $biller }}', 'copy-biller')"
                                            class="p-2.5 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-rp-navy transition-all shadow-sm">
                                            <i data-lucide="copy" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="pt-6 border-t border-gray-100">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-2">Bill Key
                                    </p>
                                    <div class="flex items-center justify-center gap-4">
                                        <p class="text-2xl font-black text-rp-navy tracking-tight">{{ $billKey }}</p>
                                        <button id="copy-billkey" type="button"
                                            onclick="RidePay.copyToClipboard('{{ $billKey }}', 'copy-billkey')"
                                            class="p-2.5 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-rp-navy transition-all shadow-sm">
                                            <i data-lucide="copy" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(in_array($data['transaction_status'] ?? '', ['expire', 'cancel', 'failure']))
                        <div class="flex flex-col items-center gap-8 py-12 text-center">
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 text-red-600 mb-4">
                                <i data-lucide="x-circle" class="w-12 h-12"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-900 mb-2">Transaksi Kedaluwarsa</h3>
                                <p class="text-gray-500 font-medium max-w-xs">Batas waktu pembayaran telah habis atau transaksi dibatalkan. Silakan lakukan pengajuan ulang.</p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('customer.kredit.show', $kredit->id) }}" class="inline-flex items-center justify-center px-8 py-4 bg-rp-navy text-white rounded-2xl text-sm font-bold shadow-lg shadow-rp-navy/10 hover:brightness-110 transition-all">Kembali ke Detail</a>
                            </div>
                        </div>
                    @elseif(str_contains($uMethod, 'GOPAY') || str_contains($uMethod, 'QRIS'))
                        <div class="flex flex-col items-center gap-8 py-6">
                            <img src="{{ $logoUrl }}" class="h-12 object-contain">
                            
                            <div class="p-6 bg-white border-4 border-gray-50 rounded-3xl">
                                <img src="{{ $qr_url }}" class="w-64 h-64" onerror="this.parentElement.style.display='none'" />
                            </div>

                            <div class="w-full max-w-xs space-y-3">
                                @if(str_contains($uMethod, 'GOPAY') && $deep_link)
                                    <a href="{{ $deep_link }}" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-rp-navy text-white rounded-2xl text-sm font-bold shadow-lg shadow-rp-navy/20 hover:brightness-110 transition-all">
                                        <i data-lucide="external-link" class="w-5 h-5"></i>
                                        Buka GoPay App
                                    </a>
                                @endif
                            </div>
                            
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Scan QR untuk membayar</p>
                        </div>
                    @endif

                @endif
            </div>
        </x-card>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                RidePay.kreditId = {{ $kredit->id }};
                RidePay.orderId = '{{ $order_id }}';
                @if (!$is_paid)
                    RidePay.startPoll();
                @else
                    createIcons({
                        icons
                    });
                @endif
            });
        </script>
    @endpush
@endsection
