import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/inter/latin-700.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'sweetalert2/dist/sweetalert2.min.css';
import '../css/app.css';

import Swal from 'sweetalert2';
import ApexCharts from 'apexcharts';

window.Swal = Swal;
window.ApexCharts = ApexCharts;

window.confirmDelete = function (title, text, formId) {
    Swal.fire({
        title: title || 'Apakah anda yakin?',
        text: text || 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#18181b',
        cancelButtonColor: '#a1a1aa',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-xl border shadow-xl',
            confirmButton: 'rounded-md px-5 py-2 text-sm font-medium',
            cancelButton: 'rounded-md px-5 py-2 text-sm font-medium',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
            }
            const form = document.getElementById(formId);
            if (form) form.submit();
        }
    });
};

window.openDialog = function (id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (typeof el.showModal === 'function') el.showModal();
    else el.setAttribute('open', '');
    document.body.style.overflow = 'hidden';
};

window.closeDialog = function (id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (typeof el.close === 'function') el.close();
    else el.removeAttribute('open');
    document.body.style.overflow = '';
};

window.toggleSidebar = function () {
    document.getElementById('sidebar')?.classList.toggle('-translate-x-full');
    document.getElementById('sidebarOverlay')?.classList.toggle('hidden');
};

document.addEventListener('click', (e) => {
    if (e.target.classList?.contains('modal-backdrop')) {
        const d = e.target.closest('dialog');
        if (d) {
            d.close();
            document.body.style.overflow = '';
        }
    }
});

document.addEventListener(
    'close',
    (e) => {
        if (e.target?.tagName === 'DIALOG') document.body.style.overflow = '';
    },
    true
);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    document.querySelectorAll('form').forEach((form) => {
        if (
            !form.getAttribute('action')?.includes('delete') &&
            !form.hasAttribute('data-modal-form')
        ) {
            form.addEventListener('submit', () => {
                const overlay = document.getElementById('loading-overlay');
                if (overlay) {
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                }
            });
        }
    });

    const exportBtn = document.getElementById('exportDropdown');
    if (exportBtn) {
        const menu = document.getElementById('exportMenu');
        exportBtn.addEventListener('click', () => menu?.classList.toggle('hidden'));
        document.addEventListener('click', (e) => {
            if (!exportBtn.contains(e.target) && !menu?.contains(e.target)) {
                menu?.classList.add('hidden');
            }
        });
    }
});

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    window.deferredPrompt = e;
    const btn = document.getElementById('pwa-install-btn');
    if (btn) btn.style.display = 'inline-flex';
});

document.addEventListener('click', (e) => {
    if (e.target.closest?.('#pwa-install-btn') && window.deferredPrompt) {
        window.deferredPrompt.prompt();
        window.deferredPrompt = null;
    }
});
