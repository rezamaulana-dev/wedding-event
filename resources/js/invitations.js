const page = document.getElementById('invitations-page');

if (page) {
    const endpoints = {
        send: page.dataset.sendUrl,
        bulk: page.dataset.bulkUrl,
        cancel: page.dataset.cancelUrl,
        reactivate: page.dataset.reactivateUrl,
    };

    const bulkBar = document.getElementById('invitation-bulk-bar');
    const bulkCount = document.getElementById('invitation-bulk-count');
    const items = () => Array.from(page.querySelectorAll('[data-select-item]:checked'));
    const allItems = () => Array.from(page.querySelectorAll('[data-select-item]:not(:disabled)'));
    const selectAll = () => page.querySelector('[data-select-all]');

    const syncBulk = () => {
        const selected = items();

        bulkBar?.classList.toggle('hidden', selected.length === 0);

        if (bulkCount) {
            bulkCount.textContent = selected.length;
        }

        if (selectAll()) {
            const total = allItems().length;
            selectAll().checked = total > 0 && selected.length === total;
            selectAll().indeterminate = selected.length > 0 && selected.length < total;
        }

        document.body.classList.toggle('pb-24', selected.length > 0);
    };

    page.addEventListener('change', (event) => {
        if (event.target.matches('[data-select-all]')) {
            allItems().forEach((item) => {
                item.checked = event.target.checked;
            });
        }

        if (event.target.matches('[data-select-all]') || event.target.matches('[data-select-item]')) {
            syncBulk();
        }
    });

    page.querySelector('[data-bulk-clear]')?.addEventListener('click', () => {
        page.querySelectorAll('[data-select-item]').forEach((item) => {
            item.checked = false;
        });
        syncBulk();
    });

    page.querySelector('[data-bulk-send]')?.addEventListener('click', async () => {
        const selected = items();

        if (selected.length === 0) {
            return;
        }

        const confirmed = await window.confirmAction({
            title: 'Kirim undangan massal',
            message: `Kirim undangan ke ${selected.length} tamu terpilih? Tamu tanpa email akan dilewati.`,
            confirmLabel: 'Kirim Sekarang',
            tone: 'primary',
        });

        if (!confirmed) {
            return;
        }

        try {
            const data = await window.api(endpoints.bulk, {
                method: 'POST',
                body: { ids: selected.map((item) => Number(item.value)) },
            });
            window.toast?.(data.message, data.failed > 0 ? 'info' : 'success');
            window.setTimeout(() => window.location.reload(), 900);
        } catch (error) {
            window.toast?.(error.message, 'error');
        }
    });

    page.addEventListener('click', async (event) => {
        const sendButton = event.target.closest('[data-send-invitation]');

        if (sendButton) {
            sendButton.disabled = true;
            sendButton.classList.add('opacity-50');

            try {
                const data = await window.api(endpoints.send.replace('__ID__', sendButton.dataset.sendInvitation), { method: 'POST' });
                window.toast?.(data.message, 'success');
                window.setTimeout(() => window.location.reload(), 800);
            } catch (error) {
                window.toast?.(error.message, 'error');
                sendButton.disabled = false;
                sendButton.classList.remove('opacity-50');
            }
            return;
        }

        const cancelButton = event.target.closest('[data-cancel-invitation]');

        if (cancelButton) {
            const confirmed = await window.confirmAction({
                title: 'Batalkan undangan',
                message: `Undangan untuk ${cancelButton.dataset.guestName} tidak akan bisa diakses tamu. Lanjutkan?`,
                confirmLabel: 'Batalkan Undangan',
            });

            if (!confirmed) {
                return;
            }

            try {
                const data = await window.api(endpoints.cancel.replace('__ID__', cancelButton.dataset.cancelInvitation), { method: 'POST' });
                window.toast?.(data.message, 'success');
                window.setTimeout(() => window.location.reload(), 700);
            } catch (error) {
                window.toast?.(error.message, 'error');
            }
            return;
        }

        const reactivateButton = event.target.closest('[data-reactivate-invitation]');

        if (reactivateButton) {
            try {
                const data = await window.api(endpoints.reactivate.replace('__ID__', reactivateButton.dataset.reactivateInvitation), { method: 'POST' });
                window.toast?.(data.message, 'success');
                window.setTimeout(() => window.location.reload(), 700);
            } catch (error) {
                window.toast?.(error.message, 'error');
            }
        }
    });
}
