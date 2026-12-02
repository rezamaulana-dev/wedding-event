const page = document.getElementById('event-page');

if (page) {
    const deleteTemplate = page.dataset.photoDeleteUrl;

    page.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-photo-delete]');

        if (!button) {
            return;
        }

        const confirmed = await window.confirmAction({
            title: 'Hapus foto galeri',
            message: 'Foto akan dihapus dari galeri undangan secara permanen. Lanjutkan?',
            confirmLabel: 'Hapus Foto',
        });

        if (!confirmed) {
            return;
        }

        try {
            const data = await window.api(deleteTemplate.replace('__ID__', button.dataset.photoDelete), { method: 'DELETE' });
            window.toast?.(data.message, 'success');
            button.closest('figure')?.remove();
            window.setTimeout(() => window.location.reload(), 500);
        } catch (error) {
            window.toast?.(error.message, 'error');
        }
    });

    const galleryInput = document.getElementById('gallery-photos');
    const previewHolder = document.getElementById('gallery-preview');

    galleryInput?.addEventListener('change', () => {
        if (!previewHolder) {
            return;
        }

        previewHolder.innerHTML = '';

        Array.from(galleryInput.files ?? []).slice(0, 8).forEach((file) => {
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            image.className = 'aspect-square w-full rounded-lg border border-line object-cover';
            previewHolder.appendChild(image);
        });

        previewHolder.classList.toggle('hidden', !galleryInput.files?.length);
    });
}
