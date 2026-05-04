@php
    $metodes = $metodes ?? \App\Models\MetodePembayaran::all();
@endphp
<x-modal id="modal-payment" title="Pembayaran Digital">
    <div id="payment-step-1" class="space-y-4">
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
            <label class="block mb-1 text-[10px] font-bold text-gray-400 uppercase tracking-wider" id="payment-label">
                {{ isset($isDP) && $isDP ? 'Jumlah Down Payment' : 'Jumlah Angsuran' }}
            </label>
            <p class="text-xl font-extrabold text-rp-navy" id="payment-amount-display">
                Rp {{ number_format($amount ?? 0, 0, ',', '.') }}
            </p>
            <input type="hidden" id="total_bayar_input" value="{{ $amount ?? 0 }}">
        </div>
        <input type="hidden" id="selected_method" value="">
        
        <div class="space-y-4">
            <label class="block text-sm font-bold text-gray-700">Pilih Metode Pembayaran</label>
            
            <div class="grid grid-cols-2 gap-3">
                @foreach($metodes->where('metode_pembayaran', '!=', 'CASH') as $m)
                    <button type="button" onclick="RidePay.selectMethod('{{ $m->id }}')" 
                        class="payment-option border-2 border-gray-100 rounded-xl p-6 flex flex-col items-center justify-center min-h-[100px] hover:border-rp-navy transition-all group" 
                        data-method="{{ $m->id }}">
                        @if($m->url_logo)
                            <img src="{{ $m->url_logo }}" alt="{{ $m->metode_pembayaran }}" class="h-10 object-contain transition-all">
                        @else
                            <span class="text-xs font-bold text-gray-400">{{ $m->metode_pembayaran }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <x-button id="btn-charge" onclick="RidePay.charge()" class="w-full" size="lg" disabled="true">
            Bayar Sekarang
        </x-button>
    </div>
    <div id="payment-step-2" class="hidden space-y-4">
        <div id="payment-details"></div>
    </div>
</x-modal>
