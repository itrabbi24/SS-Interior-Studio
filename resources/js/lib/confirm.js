import { t } from '@/lib/i18n';
// Themed SweetAlert2 helpers (loaded lazily to keep the public bundle small).
export async function confirmDelete(what = t('this item'), text = t('This cannot be undone.')) {
    const { default: Swal } = await import('sweetalert2');
    const r = await Swal.fire({
        title: t('Delete {what}?', { what }), text, icon: 'warning', showCancelButton: true,
        confirmButtonText: t('Yes, delete'), cancelButtonText: t('Cancel'), reverseButtons: true,
        customClass: { confirmButton: 'danger' }, focusCancel: true,
    });
    return r.isConfirmed;
}

export async function confirmAction(title, text = '', confirmButtonText = t('Continue')) {
    const { default: Swal } = await import('sweetalert2');
    const r = await Swal.fire({ title, text, icon: 'question', showCancelButton: true, confirmButtonText, cancelButtonText: t('Cancel'), reverseButtons: true });
    return r.isConfirmed;
}

export async function success(title, text = '') {
    const { default: Swal } = await import('sweetalert2');
    return Swal.fire({ title, text, icon: 'success', timer: 2200, showConfirmButton: false });
}
