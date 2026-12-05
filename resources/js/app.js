import './bootstrap';
import '@fontsource-variable/plus-jakarta-sans';
import 'bootstrap-icons/font/bootstrap-icons.min.css';

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;

    /* ---------- Popup (<dialog>) ---------- */
    const openDialog = (dlg) => {
        document.querySelectorAll('dialog[open]').forEach((d) => d !== dlg && d.close());
        if (!dlg.open) dlg.showModal();
        root.classList.add('overflow-hidden');
    };

    document.addEventListener('close', () => {
        if (!document.querySelector('dialog[open]')) root.classList.remove('overflow-hidden');
    }, true);

    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-modal-open]');
        if (opener) {
            const dlg = document.getElementById(opener.dataset.modalOpen);
            if (dlg) {
                if (opener.dataset.productId) {
                    const select = dlg.querySelector('select[name="product_id"]');
                    if (select) select.value = opener.dataset.productId;
                }
                openDialog(dlg);
            }
            return;
        }

        if (e.target.closest('[data-modal-close]')) {
            e.target.closest('dialog')?.close();
            return;
        }
        if (e.target instanceof HTMLDialogElement) e.target.close();
    });

    document.querySelectorAll('dialog[data-open-on-load="1"]').forEach(openDialog);

    /* ---------- Menu mobile ---------- */
    const navBtn = document.getElementById('navToggle');
    const nav = document.getElementById('mainNav');
    navBtn?.addEventListener('click', () => {
        const open = nav.classList.toggle('hidden') === false;
        navBtn.setAttribute('aria-expanded', String(open));
    });

    /* ---------- Tombol WhatsApp mengambang ---------- */
    const fab = document.getElementById('waFab');
    const popup = document.getElementById('waPopup');
    if (fab && popup) {
        const toggle = (open) => {
            popup.hidden = !open;
            fab.setAttribute('aria-expanded', String(open));
        };
        fab.addEventListener('click', () => toggle(popup.hidden));
        document.getElementById('waClose')?.addEventListener('click', () => toggle(false));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') toggle(false); });
    }

    /* ---------- Sidebar Admin (mobile drawer) ---------- */
    const adminSidebar = document.getElementById('adminSidebar');
    const adminToggle = document.getElementById('adminSidebarToggle');
    const adminClose = document.getElementById('adminSidebarClose');
    const adminBackdrop = document.getElementById('adminBackdrop');
    if (adminSidebar && adminToggle) {
        const setSidebar = (open) => {
            adminSidebar.classList.toggle('-translate-x-full', !open);
            adminBackdrop?.classList.toggle('hidden', !open);
            adminToggle.setAttribute('aria-expanded', String(open));
        };
        adminToggle.addEventListener('click', () => setSidebar(adminSidebar.classList.contains('-translate-x-full')));
        adminClose?.addEventListener('click', () => setSidebar(false));
        adminBackdrop?.addEventListener('click', () => setSidebar(false));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setSidebar(false);
        });
    }

    /* ---------- Konfirmasi Hapus di Admin (<dialog>) ---------- */
    const confirmModal = document.getElementById('confirmDeleteModal');
    const confirmMsg = document.getElementById('confirmDeleteMessage');
    const confirmAccept = document.getElementById('confirmDeleteAccept');
    let pendingDeleteForm = null;

    const applyLoadingState = (form) => {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            submitBtn.setAttribute('aria-busy', 'true');
            submitBtn.dataset.originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
        }
    };

    if (confirmModal && confirmAccept) {
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form instanceof HTMLFormElement && form.dataset.confirmDelete && form.dataset.confirmed !== '1') {
                e.preventDefault();
                pendingDeleteForm = form;
                if (confirmMsg) {
                    confirmMsg.textContent = form.dataset.confirmDelete;
                }
                openDialog(confirmModal);
            }
        });

        confirmAccept.addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.dataset.confirmed = '1';
                confirmAccept.disabled = true;
                confirmAccept.textContent = 'Menghapus...';
                confirmModal.close();
                pendingDeleteForm.submit();
                pendingDeleteForm = null;
            }
        });
    }

    /* ---------- Loading State Form POST/PUT (R-27) ---------- */
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (e.defaultPrevented) return;
        if (form.method.toUpperCase() === 'GET') return;

        applyLoadingState(form);
    });
});
