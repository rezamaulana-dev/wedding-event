import { Html5Qrcode } from 'html5-qrcode';

function initScanner() {
    const root = document.getElementById('scanner-root');

    if (!root) {
        return;
    }

    const endpoints = {
        validate: root.dataset.validateUrl,
        checkin: root.dataset.checkinUrl,
        stats: root.dataset.statsUrl,
    };

    const resultBox = document.getElementById('scanner-result');
    const idleBox = document.getElementById('scanner-idle');
    const statusChip = document.getElementById('scanner-status');
    const startButton = document.getElementById('scanner-start');
    const stopButton = document.getElementById('scanner-stop');
    const cameraFrame = document.getElementById('scanner-camera');
    const manualForm = document.getElementById('scanner-manual-form');
    const manualInput = document.getElementById('scanner-manual-input');

    let scanner = null;
    let running = false;
    let lastPayload = null;
    let lastPayloadAt = 0;
    let busy = false;

    const setStatus = (label, tone = 'neutral') => {
        if (!statusChip) {
            return;
        }

        const tones = {
            neutral: 'badge-neutral',
            success: 'badge-success',
            danger: 'badge-danger',
            warning: 'badge-warning',
        };

        statusChip.className = `badge ${tones[tone] ?? tones.neutral}`;
        statusChip.textContent = label;
    };

    const updateStats = (stats) => {
        if (!stats) {
            return;
        }

        Object.entries(stats).forEach(([key, value]) => {
            document.querySelectorAll(`[data-stat="${key}"]`).forEach((node) => {
                node.textContent = new Intl.NumberFormat('id-ID').format(value);
            });
        });
    };

    const showResult = (html) => {
        if (!resultBox) {
            return;
        }

        resultBox.innerHTML = html;
        resultBox.classList.remove('hidden');
        if (idleBox) {
            idleBox.classList.add('hidden');
        }
        window.refreshIcons?.();
    };

    const clearResult = () => {
        resultBox?.classList.add('hidden');
        if (resultBox) {
            resultBox.innerHTML = '';
        }
        idleBox?.classList.remove('hidden');
    };

    const stopCamera = async () => {
        if (!scanner || !running) {
            return;
        }

        try {
            await scanner.stop();
            await scanner.clear();
        } catch {
            // Camera may already be stopped; ignore.
        }

        running = false;
        cameraFrame?.classList.add('hidden');
        startButton?.classList.remove('hidden');
        stopButton?.classList.add('hidden');
        setStatus('Kamera nonaktif');
    };

    const request = async (url, token, button = null) => {
        if (busy) {
            return;
        }

        busy = true;
        button && window.setLoading?.(button, true, 'Memeriksa...');

        try {
            const data = await window.api(url, { method: 'POST', body: { token } });
            showResult(data.html);
            updateStats(data.stats);
            window.toast?.(data.message, data.state === 'valid' ? 'info' : 'success');
            setStatus(
                data.state === 'valid' ? 'Undangan valid' : data.state === 'checked_in' ? 'Check-in berhasil' : 'Perlu perhatian',
                data.state === 'valid' ? 'success' : data.state === 'checked_in' ? 'success' : 'warning',
            );
        } catch (error) {
            if (error.data?.html) {
                showResult(error.data.html);
                updateStats(error.data.stats);
            } else {
                window.toast?.(error.message, 'error');
            }
            setStatus('Tidak valid', 'danger');
        } finally {
            busy = false;
            button && window.setLoading?.(button, false);
        }
    };

    const handlePayload = async (text) => {
        const now = Date.now();

        if (text === lastPayload && now - lastPayloadAt < 4000) {
            return;
        }

        lastPayload = text;
        lastPayloadAt = now;

        if (running) {
            await stopCamera();
        }

        setStatus('Memeriksa QR...');
        await request(endpoints.validate, text);
    };

    const startCamera = async () => {
        if (running) {
            return;
        }

        if (!cameraFrame) {
            return;
        }

        cameraFrame.classList.remove('hidden');
        startButton?.classList.add('hidden');
        stopButton?.classList.remove('hidden');
        clearResult();
        setStatus('Kamera aktif');

        try {
            scanner = scanner ?? new Html5Qrcode('scanner-camera', { verbose: false });

            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                (decodedText) => {
                    handlePayload(decodedText);
                },
                () => {},
            );

            running = true;
        } catch (error) {
            running = false;
            cameraFrame.classList.add('hidden');
            startButton?.classList.remove('hidden');
            stopButton?.classList.add('hidden');
            setStatus('Kamera gagal diakses', 'danger');
            window.toast?.(
                'Kamera tidak dapat diakses. Gunakan input manual atau pastikan izin kamera diberikan.',
                'error',
            );
        }
    };

    startButton?.addEventListener('click', startCamera);
    stopButton?.addEventListener('click', stopCamera);

    manualForm?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const token = manualInput?.value?.trim();

        if (!token) {
            window.toast?.('Masukkan token undangan terlebih dahulu.', 'error');
            return;
        }

        await handlePayload(token);
        manualInput.value = '';
    });

    resultBox?.addEventListener('click', async (event) => {
        const confirmButton = event.target.closest('[data-checkin-confirm]');

        if (!confirmButton) {
            return;
        }

        const token = confirmButton.getAttribute('data-token');
        await request(endpoints.checkin, token, confirmButton);
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && running) {
            stopCamera();
        }
    });

    window.addEventListener('beforeunload', () => {
        if (running) {
            scanner?.stop().catch(() => {});
        }
    });
}

document.addEventListener('DOMContentLoaded', initScanner);
