document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('menu-toggle');
    const closeBtn = document.getElementById('sidebar-close');

    if (sidebar && backdrop && openBtn) {
        const setMenuOpen = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && closeBtn) {
                closeBtn.focus();
            } else if (!open) {
                openBtn.focus();
            }
        };

        openBtn.addEventListener('click', () => {
            const expanded = openBtn.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!expanded);
        });

        backdrop.addEventListener('click', () => setMenuOpen(false));
        if (closeBtn) {
            closeBtn.addEventListener('click', () => setMenuOpen(false));
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                setMenuOpen(false);
            }
        });
    }

    // Dialog konfirmasi penghapusan agar tombol hapus punya konfirmasi aksesibel (Esc untuk batal).
    const confirmDialog = document.getElementById('delete-confirm-dialog');
    const confirmTitle = document.getElementById('delete-confirm-title');
    const confirmMessage = document.getElementById('delete-confirm-message');
    const confirmSubmitBtn = document.getElementById('delete-confirm-submit');
    const confirmCancelBtn = document.getElementById('delete-confirm-cancel');
    let pendingForm = null;

    if (confirmDialog && typeof confirmDialog.showModal === 'function') {
        document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirmed === 'true') {
                    return;
                }
                event.preventDefault();
                pendingForm = form;
                confirmTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus Data';
                confirmMessage.textContent = form.dataset.confirmMessage || 'Data yang dihapus tidak dapat dikembalikan.';
                confirmDialog.showModal();
            });
        });

        confirmCancelBtn?.addEventListener('click', () => {
            pendingForm = null;
            confirmDialog.close();
        });

        confirmSubmitBtn?.addEventListener('click', () => {
            if (!pendingForm) {
                return;
            }
            const formToSubmit = pendingForm;
            pendingForm = null;
            formToSubmit.dataset.confirmed = 'true';
            confirmDialog.close();
            formToSubmit.submit();
        });

        confirmDialog.addEventListener('cancel', () => {
            pendingForm = null;
        });
    }

    // Pratinjau gambar obat sebelum form dikirim dan reset saat pemilihan file dibatalkan.
    const gambarInput = document.getElementById('gambar');
    const gambarPreview = document.getElementById('gambar-preview');
    if (gambarInput && gambarPreview) {
        const initialSrc = gambarPreview.dataset.initialSrc || '';

        const resetPreview = () => {
            if (initialSrc !== '') {
                gambarPreview.src = initialSrc;
                gambarPreview.hidden = false;
            } else {
                gambarPreview.removeAttribute('src');
                gambarPreview.hidden = true;
            }
        };

        gambarInput.addEventListener('change', () => {
            const file = gambarInput.files?.[0];
            if (!file) {
                resetPreview();
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                gambarPreview.src = String(e.target?.result || '');
                gambarPreview.hidden = false;
            };
            reader.readAsDataURL(file);
        });
    }

    // Tampilkan informasi stok dan status kedaluwarsa obat terpilih pada form kunjungan.
    const obatSelect = document.getElementById('obat_id');
    const stokInfo = document.getElementById('obat-stok-info');
    if (obatSelect && stokInfo) {
        const updateStokHint = () => {
            const option = obatSelect.options[obatSelect.selectedIndex];
            const stok = option?.getAttribute('data-stok');
            const satuan = option?.getAttribute('data-satuan');
            const isExpired = option?.getAttribute('data-kadaluarsa') === '1';
            const tglEd = option?.getAttribute('data-tanggal-kadaluarsa');

            if (stok === null || !satuan) {
                stokInfo.textContent = 'Pilih obat untuk melihat sisa stok yang tersedia.';
                return;
            }

            if (isExpired) {
                stokInfo.textContent = `Obat ini kedaluwarsa pada ${tglEd || '-'} dan tidak dapat diberikan. Pilih obat lain yang masih berlaku.`;
                return;
            }

            stokInfo.textContent = `Stok tersedia saat ini: ${stok} ${satuan} (berlaku s.d. ${tglEd || '-'}).`;
        };
        obatSelect.addEventListener('change', updateStokHint);
        updateStokHint();
    }
});
