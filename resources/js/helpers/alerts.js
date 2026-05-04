import Swal from 'sweetalert2';
window.Swal = Swal;

export const RidePayAlert = {
    config: {
        confirmButtonColor: '#0B1F3A',
        cancelButtonColor: '#64748B',
        customClass: {
            confirmButton: 'font-bold px-8 py-3 text-sm',
            cancelButton: 'font-bold px-8 py-3 text-sm'
        },
        buttonsStyling: true
    },
    success(msg) {
        return Swal.fire({ ...this.config, icon: 'success', title: 'Berhasil', text: msg });
    },
    error(msg) {
        return Swal.fire({ ...this.config, icon: 'error', title: 'Kesalahan', text: msg });
    },
    confirm(msg) {
        return Swal.fire({
            ...this.config,
            icon: 'question',
            title: 'Konfirmasi',
            text: msg,
            showCancelButton: true,
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
        });
    },
    loading(msg = 'Sedang memproses...') {
        return Swal.fire({
            ...this.config,
            title: msg,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    },
    close() {
        Swal.close();
    }
};

window.RidePayAlert = RidePayAlert;
