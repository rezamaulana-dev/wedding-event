const page = document.getElementById('guests-page');

if (page) {
    const endpoints = {
        index: page.dataset.indexUrl,
        store: page.dataset.storeUrl,
        show: page.dataset.showUrl,
        update: page.dataset.updateUrl,
        destroy: page.dataset.deleteUrl,
        send: page.dataset.sendUrl,
        qr: page.dataset.qrUrl,
        qrDownload: page.dataset.qrDownloadUrl,
        regenerate: page.dataset.regenerateUrl,
        bulk: page.dataset.bulkUrl,
    };

    const filtersForm = document.getElementById('guest-filters');
    const results = document.getElementById('guest-results');
    const form = document.getElementById('guest-form');
    const modal = document.getElementById('guest-modal');
    const detailContent = document.getElementById('guest-detail-content');
    const bulkBar = document.getElementById('guest-bulk-bar');
    const bulkCount = document.getElementById('guest-bulk-count');
    const selectAll = () => results?.querySelector('[data-select-all]');
    const selectedItems = () => Array.from(results?.querySelectorAll('[data-select-item]:checked') ?? []);

    const urlFor = (template, id) => template.replace('__ID__', id);

    const filterParams = () => {
        const params = new URLSearchParams();

        new FormData(filtersForm).forEach((value, key) => {
            if (String(value).trim() !== '') {
                params.set(key, value);
            }
        });

        return params;
    };

    const updateSummary = (summary) => {
        Object.entries(summary ?? {}).forEach(([key, value]) => {
            const node = page.querySelector(`[data-guest-summary="${key}"]`);

            if (node) {
                node.textContent = new Intl.NumberFormat('id-ID').format(value);
            }
        });
    };

    const loadResults = async (url = null) => {
        const target = url ?? `${endpoints.index}?${filterParams().toString()}`;

        results.style.opacity = '0.5';

        try {
            const data = await window.api(target);
            results.innerHTML = data.html;
            updateSummary(data.summary);
            window.refreshIcons?.();

            const cleanUrl = new URL(target, window.location.origin);
            window.history.replaceState({}, '', cleanUrl.pathname + cleanUrl.search);
            syncBulkBar();
        } catch (error) {
            window.toast?.(error.message, 'error');
        } finally {
            results.style.opacity = '1';
        }
    };

    let searchTimer = null;

    filtersForm?.querySelector('[data-live-search]')?.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => loadResults(), 350);
    });

    filtersForm?.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', () => loadResults());
    });

    filtersForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        loadResults();
    });

    page.querySelector('[data-filter-reset]')?.addEventListener('click', (event) => {
        event.preventDefault();
        filtersForm.reset();
        loadResults(endpoints.index);
    });

    const syncBulkBar = () => {
        const items = selectedItems();
        const all = results?.querySelectorAll('[data-select-item]') ?? [];

        if (bulkBar) {
            bulkBar.classList.toggle('hidden', items.length === 0);
        }

        if (bulkCount) {
            bulkCount.textContent = items.length;
        }

        if (selectAll()) {
            selectAll().checked = all.length > 0 && items.length === all.length;
            selectAll().indeterminate = items.length > 0 && items.length < all.length;
        }

        document.body.classList.toggle('pb-24', items.length > 0);
    };

    results?.addEventListener('change', (event) => {
        if (event.target.matches('[data-select-all]') || event.target.matches('[data-select-item]')) {
            if (event.target.matches('[data-select-all]')) {
                results.querySelectorAll('[data-select-item]').forEach((item) => {
                    item.checked = event.target.checked;
                });
            }

            syncBulkBar();
        }
    });

    document.querySelector('[data-bulk-clear]')?.addEventListener('click', () => {
        selectedItems().forEach((item) => {
            item.checked = false;
        });
        if (selectAll()) {
            selectAll().checked = false;
        }
        syncBulkBar();
    });

    document.addEventListener('click', (event) => {
        const pagination = event.target.closest('[data-pagination-link]');
        if (pagination && results?.contains(pagination)) {
            event.preventDefault();
            loadResults(pagination.href);
        }
    });

    const resetForm = () => {
        form.reset();
        form.action = endpoints.store;
        form.querySelector('[data-method-field]').value = 'POST';
        form.querySelector('#guest-count').value = 1;
        form.querySelector('#guest-rsvp').value = 'pending';
        window.clearFormErrors?.(form);
    };

    document.addEventListener('click', async (event) => {
        const createButton = event.target.closest('[data-guest-create]');

        if (createButton) {
            event.preventDefault();
            resetForm();
            window.openModal?.('guest-modal');
            return;
        }

        const editButton = event.target.closest('[data-guest-edit]');

        if (editButton) {
            event.preventDefault();
            const guest = JSON.parse(editButton.dataset.guestEdit);
            resetForm();
            form.querySelector('#guest-name').value = guest.name ?? '';
            form.querySelector('#guest-email').value = guest.email ?? '';
            form.querySelector('#guest-phone').value = guest.phone ?? '';
            form.querySelector('#guest-address').value = guest.address ?? '';
            form.querySelector('#guest-count').value = guest.guest_count ?? 1;
            form.querySelector('#guest-rsvp').value = guest.rsvp_status ?? 'pending';
            form.action = urlFor(endpoints.update, guest.id);
            form.querySelector('[data-method-field]').value = 'PUT';
            window.openModal?.('guest-modal');
            return;
        }

        const detailButton = event.target.closest('[data-guest-detail]');

        if (detailButton) {
            event.preventDefault();
            detailContent.innerHTML = '<div class="flex items-center justify-center py-10 text-muted"><span class="h-5 w-5 animate-spin rounded-full border-2 border-current border-t-transparent"></span></div>';
            window.openModal?.('guest-detail-modal');

            try {
                const data = await window.api(urlFor(endpoints.show, detailButton.dataset.guestDetail));
                detailContent.innerHTML = data.html;
                window.refreshIcons?.();
            } catch (error) {
                detailContent.innerHTML = `<p class="py-6 text-center text-sm text-danger">${error.message}</p>`;
            }
            return;
        }

        const qrButton = event.target.closest('[data-guest-qr]');

        if (qrButton) {
            event.preventDefault();
            const id = qrButton.dataset.guestQr;
            document.getElementById('guest-qr-name').textContent = qrButton.dataset.guestName ?? '';
            document.getElementById('guest-qr-image').src = `${urlFor(endpoints.qr, id)}?v=${Date.now()}`;
            document.getElementById('guest-qr-download').href = urlFor(endpoints.qrDownload, id);
            document.getElementById('guest-qr-regenerate').dataset.guestId = id;
            window.openModal?.('guest-qr-modal');
            return;
        }

        const sendButton = event.target.closest('[data-guest-send]');

        if (sendButton) {
            event.preventDefault();
            sendButton.disabled = true;
            sendButton.classList.add('opacity-50');

            try {
                const data = await window.api(urlFor(endpoints.send, sendButton.dataset.guestSend), { method: 'POST' });
                window.toast?.(data.message, 'success');
                loadResults();
            } catch (error) {
                window.toast?.(error.message, 'error');
            } finally {
                sendButton.disabled = false;
                sendButton.classList.remove('opacity-50');
            }
            return;
        }

        const deleteButton = event.target.closest('[data-guest-delete]');

        if (deleteButton) {
            event.preventDefault();
            const confirmed = await window.confirmAction({
                title: 'Hapus tamu',
                message: `Tamu ${deleteButton.dataset.guestName} beserta undangan dan QR code-nya akan dihapus permanen. Lanjutkan?`,
                confirmLabel: 'Hapus Tamu',
            });

            if (!confirmed) {
                return;
            }

            try {
                const data = await window.api(urlFor(endpoints.destroy, deleteButton.dataset.guestDelete), { method: 'DELETE' });
                window.toast?.(data.message, 'success');
                loadResults();
            } catch (error) {
                window.toast?.(error.message, 'error');
            }
        }
    });

    document.getElementById('guest-qr-regenerate')?.addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const id = button.dataset.guestId;

        if (!id) {
            return;
        }

        window.setLoading?.(button, true, 'Membuat...');

        try {
            const data = await window.api(urlFor(endpoints.regenerate, id), { method: 'POST' });
            document.getElementById('guest-qr-image').src = `${urlFor(endpoints.qr, id)}?v=${Date.now()}`;
            window.toast?.(data.message, 'success');
        } catch (error) {
            window.toast?.(error.message, 'error');
        } finally {
            window.setLoading?.(button, false);
        }
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submit = form.querySelector('[type="submit"]');
        window.clearFormErrors?.(form);
        window.setLoading?.(submit, true, 'Menyimpan...');

        try {
            const data = await window.api(form.action, { method: 'POST', body: new FormData(form) });
            window.closeModal?.('guest-modal');
            window.toast?.(data.message, 'success');
            await loadResults();
        } catch (error) {
            window.applyFormErrors?.(form, error.errors ?? {}, error.message);
            window.toast?.(error.message, 'error');
        } finally {
            window.setLoading?.(submit, false);
        }
    });

    document.querySelector('[data-bulk-delete]')?.addEventListener('click', async () => {
        const items = selectedItems();

        if (items.length === 0) {
            return;
        }

        const confirmed = await window.confirmAction({
            title: 'Hapus tamu terpilih',
            message: `${items.length} tamu akan dihapus permanen beserta undangannya. Lanjutkan?`,
            confirmLabel: 'Hapus Semua',
        });

        if (!confirmed) {
            return;
        }

        try {
            const data = await window.api(endpoints.bulk, {
                method: 'POST',
                body: { action: 'delete', ids: items.map((item) => Number(item.value)) },
            });
            window.toast?.(data.message, 'success');
            await loadResults();
        } catch (error) {
            window.toast?.(error.message, 'error');
        }
    });

    document.querySelector('[data-bulk-send]')?.addEventListener('click', async () => {
        const items = selectedItems();

        if (items.length === 0) {
            return;
        }

        const confirmed = await window.confirmAction({
            title: 'Kirim undangan',
            message: `Kirim undangan ke ${items.length} tamu terpilih? Tamu tanpa email akan dilewati.`,
            confirmLabel: 'Kirim Sekarang',
            tone: 'primary',
        });

        if (!confirmed) {
            return;
        }

        try {
            const data = await window.api(endpoints.bulk, {
                method: 'POST',
                body: { action: 'send', ids: items.map((item) => Number(item.value)) },
            });
            window.toast?.(data.message, data.failed > 0 ? 'info' : 'success');
            await loadResults();
        } catch (error) {
            window.toast?.(error.message, 'error');
        }
    });

    window.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            document.getElementById('guest-search')?.focus();
        }
    });
}
