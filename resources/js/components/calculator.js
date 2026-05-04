export function initCalculator() {
    const form = document.getElementById('form-pengajuan');
    if (!form) return;

    const triggerFields = ['harga_cash', 'dp', 'id_jenis_cicilan', 'id_asuransi'];
    const recalc = () => {
        const vals = {};
        let ok = true;
        triggerFields.forEach(f => {
            const el = form.querySelector(`[name="${f}"]`);
            vals[f] = el?.value;
            if (!vals[f]) ok = false;
        });
        if (!ok) return;

        fetch('/admin/pengajuan/hitung', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(vals),
        })
            .then(r => r.json())
            .then(data => {
                const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID', { maximumFractionDigits: 0 });
                const elHarga = document.getElementById('calc-harga-kredit');
                const elCicilan = document.getElementById('calc-cicilan-bulan');
                const elAsuransi = document.getElementById('calc-asuransi-bulan');
                const elTotal = document.getElementById('calc-total-bulan');

                if (elHarga) elHarga.textContent = fmt(data.harga_kredit);
                if (elCicilan) elCicilan.textContent = fmt(data.cicilan_per_bulan);
                if (elAsuransi) elAsuransi.textContent = fmt(data.biaya_asuransi_per_bulan);
                if (elTotal) elTotal.textContent = fmt(data.total_per_bulan);
                document.getElementById('kredit-summary')?.classList.remove('hidden');
            })
            .catch(() => { });
    };

    triggerFields.forEach(f => {
        form.querySelector(`[name="${f}"]`)?.addEventListener('change', recalc);
        form.querySelector(`[name="${f}"]`)?.addEventListener('input', recalc);
    });
}
