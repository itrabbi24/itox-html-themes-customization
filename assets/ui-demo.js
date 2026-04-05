(function () {
    'use strict';

    const toastButton = document.getElementById('show-toast-demo');
    const swalButton = document.getElementById('show-swal-demo');
    const confirmButton = document.getElementById('show-confirm-demo');
    const modalSaveButton = document.getElementById('modal-save-demo');

    if (toastButton) {
        toastButton.addEventListener('click', () => {
            Toastify({
                text: 'ITox demo toast is working perfectly.',
                duration: 3000,
                close: true,
                gravity: 'top',
                position: 'right',
                backgroundColor: 'linear-gradient(to right, #2563eb, #38bdf8)'
            }).showToast();
        });
    }

    if (swalButton) {
        swalButton.addEventListener('click', () => {
            Swal.fire({
                title: 'SweetAlert Demo',
                text: 'This alert can be reused for success, error, warning or custom confirmations.',
                icon: 'success',
                confirmButtonText: 'Looks Good'
            });
        });
    }

    if (confirmButton) {
        confirmButton.addEventListener('click', () => {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This is a safe demo confirmation dialog.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, continue'
            }).then((result) => {
                if (result.isConfirmed) {
                    Toastify({
                        text: 'Confirmed action completed.',
                        duration: 2500,
                        close: true,
                        gravity: 'top',
                        position: 'right',
                        backgroundColor: 'linear-gradient(to right, #16a34a, #22c55e)'
                    }).showToast();
                }
            });
        });
    }

    if (modalSaveButton) {
        modalSaveButton.addEventListener('click', () => {
            Toastify({
                text: 'Modal save demo triggered successfully.',
                duration: 2500,
                close: true,
                gravity: 'top',
                position: 'right',
                backgroundColor: 'linear-gradient(to right, #7c3aed, #a855f7)'
            }).showToast();
        });
    }
})();
