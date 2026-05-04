import { createIcons, icons } from 'lucide';
import 'flowbite';
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import './helpers/alerts';
import { initCarousel } from './components/carousel';
import { initCalculator } from './components/calculator';
import { initReports } from './components/report';
import './components/payment';
import Chart from 'chart.js/auto';

window.Chart = Chart;

window.closeModal = (id) => {
    if (typeof FlowbiteInstances !== 'undefined') {
        const modal = FlowbiteInstances.getInstance('Modal', id);
        if (modal) {
            modal.hide();
            return;
        }
    }
    const el = document.getElementById(id);
    if (el) {
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
    initCarousel();
    initCalculator();
    initReports();

    flatpickr('.rp-datepicker', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd-m-Y',
        locale: Indonesian,
        disableMobile: true,
        shorthandCurrentMonth: true,
        monthSelectorType: 'static',
        nextArrow: '<i data-lucide="arrow-right" class="w-4 h-4 text-gray-500"></i>',
        prevArrow: '<i data-lucide="arrow-left" class="w-4 h-4 text-gray-500"></i>',
        onReady: function() {
            createIcons({ icons });
        },
        onMonthChange: function() {
            createIcons({ icons });
        },
        onYearChange: function() {
            createIcons({ icons });
        }
    });

    setTimeout(() => {
        if (typeof FlowbiteInstances !== 'undefined') {
            const modals = FlowbiteInstances.getInstances('Modal');
            if (modals) {
                Object.keys(modals).forEach(id => {
                    const modal = modals[id];
                    const originalHide = modal.hide.bind(modal);
                    
                    modal.hide = () => {
                        const content = modal._targetEl.querySelector('.animate-modal-pop');
                        const backdrop = modal._targetEl;

                        if (content && !content.classList.contains('animate-modal-unpop')) {
                            content.classList.remove('animate-modal-pop');
                            content.classList.add('animate-modal-unpop');
                            
                            if (backdrop) {
                                backdrop.classList.remove('animate-backdrop-in');
                                backdrop.classList.add('animate-backdrop-out');
                            }

                            setTimeout(() => {
                                originalHide();                                
                                content.classList.remove('animate-modal-unpop');
                                content.classList.add('animate-modal-pop');
                                if (backdrop) {
                                    backdrop.classList.remove('animate-backdrop-out');
                                    backdrop.classList.add('animate-backdrop-in');
                                }
                            }, 200);
                        } else {
                            originalHide();
                        }
                    };
                });
            }
        }
    }, 500);
});

document.addEventListener('click', (e) => {
    const dropdowns = document.querySelectorAll('[id^="dropdown-"]');
    dropdowns.forEach(dropdown => {
        const id = dropdown.id;
        const trigger = document.querySelector(`[data-dropdown-toggle="${id}"]`);
        if (trigger && !trigger.contains(e.target) && !dropdown.contains(e.target)) {
            if (typeof FlowbiteInstances !== 'undefined') {
                const instance = FlowbiteInstances.getInstance('Dropdown', id);
                if (instance && instance.isVisible()) {
                    instance.hide();
                }
            } else if (!dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
            }
        }
    });
});

document.addEventListener('change', e => {
    if (e.target.id === 'payment_type') {
        document.getElementById('bank-group')?.classList.toggle('hidden', e.target.value !== 'bank_transfer');
    }
});

document.addEventListener('click', async e => {
    const btn = e.target.closest('.toggle-password');
    if (btn) {
        const input = btn.closest('.relative').querySelector('input');
        const icon = btn.querySelector('[data-lucide]');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        
        if (typeof createIcons === 'function') {
            createIcons({ icons });
        }
    }

    const confirmEl = e.target.closest('[data-confirm]');
    if (confirmEl) {
        e.preventDefault();
        const res = await RidePayAlert.confirm(confirmEl.dataset.confirm || 'Yakin?');
        if (res.isConfirmed) {
            const form = confirmEl.closest('form');
            if (form) form.submit();
            else if (confirmEl.href) window.location.href = confirmEl.href;
        }
    }

    const loadingEl = e.target.closest('[data-loading]');
    if (loadingEl) {
        RidePayAlert.loading(loadingEl.dataset.loading);
        setTimeout(() => RidePayAlert.close(), 3000);
    }

    const downloadBtn = e.target.closest('.download-invoice');
    if (downloadBtn) {
        e.preventDefault();
        const url = downloadBtn.dataset.url || downloadBtn.href;
        const filename = downloadBtn.dataset.filename || 'Dokumen-RidePay.pdf';
        
        RidePayAlert.loading('Menyiapkan dokumen...');
        
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error('Gagal mengunduh');
            
            const blob = await response.blob();
            const downloadUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = downloadUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(downloadUrl);
            a.remove();
            
            RidePayAlert.success('Dokumen berhasil diunduh');
        } catch (error) {
            console.error(error);
            RidePayAlert.error('Gagal mengunduh dokumen, silakan coba lagi');
        }
    }
});
