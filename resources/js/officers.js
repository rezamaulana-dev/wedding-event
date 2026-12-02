const page = document.getElementById('officers-page');

if (page) {
    const endpoints = {
        store: page.dataset.storeUrl,
        update: page.dataset.updateUrl,
        destroy: page.dataset.deleteUrl,
        toggle: page.dataset.toggleUrl,
    };

    const form = document.getElementById('officer-form');
    const passwordInput = document.getElementById('officer-password');
    const passwordHint = form.querySelector('[data-password-hint]');
    const passwordRequired = form.querySelector('[data-password-required]');

    const resetForm = () => {
        form.reset();
        form.action = endpoints.store;
        form.querySelector('[data-method-field]').value = 'POST';
        passwordInput.required = true;
        passwordInput.value = '';
        passwordHint.textContent = 'Wajib diisi untuk akun baru.';
        passwordRequired.classList.remove('hidden');
        window.clearFormErrors?.(form);
    };

    page.querySelectorAll('[data-officer-create]').forEach((button) => {
        button.addEventListener('click', () => {
            resetForm();
            window.openModal?.('officer-modal');
        });
    });

    page.addEventListener('click', async (event) => {
        const editButton = event.target.closest('[data-officer-edit]');

        if (editButton) {
            const officer = JSON.parse(editButton.dataset.officerEdit);
            resetForm();
            form.querySelector('#officer-name').value = officer.name ?? '';
            form.querySelector('#officer-email').value = officer.email ?? '';
            form.querySelector('#officer-active').checked = Boolean(officer.is_active);
            form.action = endpoints.update.replace('__ID__', officer.id);
            form.querySelector('[data-method-field]').value = 'PUT';
            passwordInput.required = false;
            passwordHint.textContent = 'Kosongkan jika tidak ingin mengubah password.';
            passwordRequired.classList.add('hidden');
            window.openModal?.('officer-modal');
            return;
        }

        const toggleButton = event.target.closest('[data-officer-toggle]');

        if (toggleButton) {
            const isActive = toggleButton.dataset.officerActive === '1';
            const confirmed = await window.confirmAction({
                title: isActive ? 'Nonaktifkan akun' : 'Aktifkan akun',
                message: isActive
                    ? `${toggleButton.dataset.officerName} tidak akan bisa login sampai akun diaktifkan kembali.`
                    : `${toggleButton.dataset.officerName} akan dapat login kembali ke dashboard petugas.`,
                confirmLabel: isActive ? 'Nonaktifkan' : 'Aktifkan',
                tone: isActive ? 'danger' : 'primary',
            });

            if (!confirmed) {
                return;
            }

            try {
                const data = await window.api(endpoints.toggle.replace('__ID__', toggleButton.dataset.officerToggle), { method: 'POST' });
                window.toast?.(data.message, 'success');
                window.setTimeout(() => window.location.reload(), 700);
            } catch (error) {
                window.toast?.(error.message, 'error');
            }
            return;
        }

        const deleteButton = event.target.closest('[data-officer-delete]');

        if (deleteButton) {
            const confirmed = await window.confirmAction({
                title: 'Hapus petugas',
                message: `Akun ${deleteButton.dataset.officerName} akan dihapus. Riwayat check-in tetap tersimpan.`,
                confirmLabel: 'Hapus Petugas',
            });

            if (!confirmed) {
                return;
            }

            try {
                const data = await window.api(endpoints.destroy.replace('__ID__', deleteButton.dataset.officerDelete), { method: 'DELETE' });
                window.toast?.(data.message, 'success');
                window.setTimeout(() => window.location.reload(), 700);
            } catch (error) {
                window.toast?.(error.message, 'error');
            }
        }
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submit = form.querySelector('[type="submit"]');
        window.clearFormErrors?.(form);
        window.setLoading?.(submit, true, 'Menyimpan...');

        try {
            const data = await window.api(form.action, { method: 'POST', body: new FormData(form) });
            window.closeModal?.('officer-modal');
            window.toast?.(data.message, 'success');
            window.setTimeout(() => window.location.reload(), 700);
        } catch (error) {
            window.applyFormErrors?.(form, error.errors ?? {}, error.message);
            window.toast?.(error.message, 'error');
        } finally {
            window.setLoading?.(submit, false);
        }
    });
}
