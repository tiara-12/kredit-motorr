import { createIcons, icons } from 'lucide';

export const RidePay = {
    kreditId: null, pengajuanId: null, isDP: false, orderId: null, poll: null,

    open(id, amount) {
        this.kreditId = id;
        this.isDP = false;
        this.updateModalUI('Jumlah Angsuran', amount);
        this.showModal();
    },

    payDP(id, amount) {
        this.pengajuanId = id;
        this.isDP = true;
        this.updateModalUI('Jumlah Down Payment', amount);
        this.showModal();
    },

    updateModalUI(label, amount) {
        const labelEl = document.getElementById('payment-label');
        const displayEl = document.getElementById('payment-amount-display');
        const inputEl = document.getElementById('total_bayar_input');
        
        if (labelEl) labelEl.textContent = label;
        if (displayEl) displayEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        if (inputEl) inputEl.value = amount;
    },

    showModal() {
        const modalId = 'modal-payment';
        const $targetEl = document.getElementById(modalId);
        
        if ($targetEl) {
            let modal;
            if (typeof FlowbiteInstances !== 'undefined') {
                modal = FlowbiteInstances.getInstance('Modal', modalId);
                if (!modal) {
                    modal = new Modal($targetEl);
                }
            } else {
                modal = new Modal($targetEl);
            }
            modal.show();
        }
    },

    close() {
        const modalId = 'modal-payment';
        if (typeof FlowbiteInstances !== 'undefined') {
            const modal = FlowbiteInstances.getInstance('Modal', modalId);
            if (modal) modal.hide();
        } else {
            document.getElementById(modalId)?.classList.add('hidden');
        }

        clearInterval(this.poll);
        this.poll = null;
        this.orderId = null;
        this.isDP = false;
        document.getElementById('payment-step-1')?.classList.remove('hidden');
        document.getElementById('payment-step-2')?.classList.add('hidden');
        const btn = document.getElementById('btn-charge');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = 'Bayar Sekarang';
        }
        
        const closeBtn = document.querySelector('[data-modal-hide="modal-payment"]');
        if (closeBtn) closeBtn.style.display = 'flex';
    },

    selectMethod(methodId) {
        document.getElementById('selected_method').value = methodId;
        document.querySelectorAll('.payment-option').forEach(el => {
            el.classList.remove('border-rp-navy', 'bg-rp-navy/5');
            el.classList.add('border-gray-100');
        });
        const selectedEl = document.querySelector(`.payment-option[data-method="${methodId}"]`);
        if (selectedEl) {
            selectedEl.classList.remove('border-gray-100');
            selectedEl.classList.add('border-rp-navy', 'bg-rp-navy/5');
        }
        const btn = document.getElementById('btn-charge');
        if (btn) btn.disabled = false;
    },

    async charge() {
        const methodId = document.getElementById('selected_method')?.value;
        const total = document.getElementById('total_bayar_input')?.value;
        
        if (!methodId) {
            RidePayAlert.error('Pilih metode pembayaran.');
            return;
        }

        const confirmText = this.isDP ? 'Yakin ingin membayar DP ini?' : 'Yakin ingin membayar cicilan ini?';
        const confirm = await RidePayAlert.confirm(confirmText);
        if (!confirm.isConfirmed) return;

        const btn = document.getElementById('btn-charge');
        btn.disabled = true; btn.textContent = 'Memproses...';

        try {
            const chargeUrl = this.isDP 
                ? `/customer/pengajuan/${this.pengajuanId}/midtrans/charge`
                : `/customer/kredit/${this.kreditId}/midtrans/charge`;

            const res = await fetch(chargeUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ method_id: methodId, total_bayar: total }),
            });
            const json = await res.json();
            if (!json.success) throw new Error(json.message || 'Gagal');

            if (json.redirect_url) {
                window.location.href = json.redirect_url;
            }
        } catch (e) {
            RidePayAlert.error(e.message);
            btn.disabled = false;
            btn.innerHTML = 'Bayar Sekarang';
        }
    },

    copyToClipboard(text, btnId) {
        if (!text) return;

        const el = document.createElement('textarea');
        el.value = text;
        el.setAttribute('readonly', '');
        el.style.position = 'absolute';
        el.style.left = '-9999px';
        document.body.appendChild(el);
        
        const selected = document.getSelection().rangeCount > 0 ? document.getSelection().getRangeAt(0) : false;
        el.select();
        
        let success = false;
        try {
            success = document.execCommand('copy');
        } catch (err) {}
        
        document.body.removeChild(el);
        if (selected) {
            document.getSelection().removeAllRanges();
            document.getSelection().addRange(selected);
        }

        const btn = document.getElementById(btnId);
        if (btn) {
            const iconEl = btn.querySelector('[data-lucide]');
            if (iconEl) {
                const originalName = iconEl.getAttribute('data-lucide');
                const newIcon = success ? 'check-circle' : 'x-circle';
                const colorClass = success ? '!bg-green-500' : '!bg-red-500';

                iconEl.setAttribute('data-lucide', newIcon);
                btn.classList.add(colorClass, '!text-white', success ? '!border-green-500' : '!border-red-500');
                createIcons({ icons });
                
                setTimeout(() => {
                    const restoredIconEl = btn.querySelector('[data-lucide]');
                    if (restoredIconEl) {
                        restoredIconEl.setAttribute('data-lucide', originalName);
                        btn.classList.remove(colorClass, '!text-white', success ? '!border-green-500' : '!border-red-500');
                        createIcons({ icons });
                    }
                }, 2000);
            }
        }
    },

    startPoll() {
        const urlParams = new URLSearchParams(window.location.search);
        const methodId = urlParams.get('method_id');
        const isDP = window.location.pathname.includes('/pengajuan/');
        const id = isDP ? window.location.pathname.split('/')[3] : this.kreditId;
        const statusUrl = isDP 
            ? `/customer/pengajuan/${id}/midtrans/status` 
            : `/customer/kredit/${this.kreditId}/midtrans/status`;
        
        this.poll = setInterval(async () => {
            if (!this.orderId) return;
            try {
                const res = await fetch(`${statusUrl}?order_id=${this.orderId}&method_id=${methodId || ''}`);
                const json = await res.json();
                const st = json.data?.transaction_status;
                if (st === 'settlement' || st === 'capture') {
                    clearInterval(this.poll);
                    
                    const msg = isDP ? 'Pembayaran DP Berhasil! Kredit Anda telah aktif.' : 'Pembayaran Berhasil! Cicilan Anda telah diperbarui.';
                    await RidePayAlert.success(msg);

                    const redirectUrl = isDP ? `/customer/kredit` : `/customer/kredit/${this.kreditId}`;
                    const btnText = isDP ? 'Lihat Daftar Kredit' : 'Lihat Detail Cicilan';

                    const successHtml = `<div class="text-center py-6 animate-fade-in">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-100 text-green-600 mb-8">
                            <i data-lucide="check-circle" class="w-12 h-12"></i>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 mb-3">Terima Kasih!</h3>
                        <p class="text-gray-500 font-medium">Pembayaran Anda sebesar <span class="text-rp-navy font-bold">Rp ${new Intl.NumberFormat('id-ID').format(json.data.gross_amount)}</span> telah kami terima.</p>
                        <div class="mt-12">
                            <button onclick="window.location.href = '${redirectUrl}'" class="w-full py-4 bg-rp-navy text-white rounded-2xl text-sm font-bold shadow-lg shadow-rp-navy/10 transition-all">${btnText}</button>
                        </div>
                    </div>`;

                    const container = document.getElementById('payment-details-container');
                    if (container) {
                        container.innerHTML = successHtml;
                    }
                    
                    createIcons({ icons });
                } else if (st === 'expire' || st === 'cancel') {
                    clearInterval(this.poll);
                    RidePayAlert.error(`Transaksi ${st.toUpperCase()}`);
                    location.href = isDP ? `/customer/pengajuan` : `/customer/kredit/${this.kreditId}`;
                }
            } catch (_) { }
        }, 5000);
    },
};

window.RidePay = RidePay;
