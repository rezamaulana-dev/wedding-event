<div id="confirm-modal" data-modal class="modal-overlay hidden">
    <div class="modal-panel px-6 py-7 text-center sm:max-w-sm">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-danger-soft text-danger">
            <x-icon name="triangle-alert" class="h-6 w-6" />
        </span>
        <h2 data-confirm-title class="mt-4 text-xl font-semibold text-ink">Konfirmasi tindakan</h2>
        <p data-confirm-message class="mt-2 text-sm text-muted">Apakah Anda yakin ingin melanjutkan?</p>
        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-center">
            <button type="button" class="btn-secondary" data-confirm-cancel>Batal</button>
            <button type="button" class="btn-danger" data-confirm-accept>Ya, lanjutkan</button>
        </div>
    </div>
</div>
