// Themed SweetAlert2 helpers (loaded lazily to keep the public bundle small).
export async function confirmDelete(what = 'this item', text = 'This cannot be undone.') {
    const { default: Swal } = await import('sweetalert2');
    const r = await Swal.fire({
        title: `Delete ${what}?`, text, icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Yes, delete', cancelButtonText: 'Cancel', reverseButtons: true,
        customClass: { confirmButton: 'danger' }, focusCancel: true,
    });
    return r.isConfirmed;
}

export async function confirmAction(title, text = '', confirmButtonText = 'Continue') {
    const { default: Swal } = await import('sweetalert2');
    const r = await Swal.fire({ title, text, icon: 'question', showCancelButton: true, confirmButtonText, reverseButtons: true });
    return r.isConfirmed;
}

export async function success(title, text = '') {
    const { default: Swal } = await import('sweetalert2');
    return Swal.fire({ title, text, icon: 'success', timer: 2200, showConfirmButton: false });
}
