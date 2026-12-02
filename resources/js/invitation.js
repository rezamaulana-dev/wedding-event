const overlay = document.getElementById('invitation-overlay');
const openButton = document.getElementById('invitation-open');

if (overlay && openButton) {
    const overlayKey = overlay.dataset.overlayKey || 'wedding.invitation.opened';

    const revealInvitation = () => {
        overlay.classList.add('is-closing');
        document.body.classList.remove('overflow-hidden');
        window.setTimeout(() => {
            overlay.remove();
        }, 700);
        sessionStorage.setItem(overlayKey, '1');
    };

    document.body.classList.add('overflow-hidden');

    if (sessionStorage.getItem(overlayKey) === '1') {
        overlay.remove();
        document.body.classList.remove('overflow-hidden');
    } else {
        openButton.addEventListener('click', revealInvitation);
    }
}

const countdown = document.getElementById('invitation-countdown');

if (countdown) {
    const target = new Date(countdown.dataset.target).getTime();
    const fields = {
        days: countdown.querySelector('[data-countdown="days"]'),
        hours: countdown.querySelector('[data-countdown="hours"]'),
        minutes: countdown.querySelector('[data-countdown="minutes"]'),
        seconds: countdown.querySelector('[data-countdown="seconds"]'),
    };

    const pad = (value) => String(Math.max(0, value)).padStart(2, '0');

    const tick = () => {
        const distance = target - Date.now();

        if (Number.isNaN(target) || distance <= 0) {
            Object.values(fields).forEach((field) => {
                if (field) {
                    field.textContent = '00';
                }
            });
            countdown.classList.add('is-finished');
            return;
        }

        fields.days.textContent = pad(Math.floor(distance / 86400000));
        fields.hours.textContent = pad(Math.floor((distance % 86400000) / 3600000));
        fields.minutes.textContent = pad(Math.floor((distance % 3600000) / 60000));
        fields.seconds.textContent = pad(Math.floor((distance % 60000) / 1000));
    };

    tick();
    window.setInterval(tick, 1000);
}

const galleryItems = Array.from(document.querySelectorAll('[data-gallery-item]'));
const lightbox = document.getElementById('lightbox');

if (galleryItems.length && lightbox) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const counter = lightbox.querySelector('[data-lightbox-counter]');
    let currentIndex = 0;

    const render = () => {
        const item = galleryItems[currentIndex];
        image.src = item.dataset.src;
        image.alt = item.dataset.caption || 'Galeri pernikahan';
        caption.textContent = item.dataset.caption || '';
        counter.textContent = `${currentIndex + 1} / ${galleryItems.length}`;
    };

    const open = (index) => {
        currentIndex = index;
        render();
        lightbox.classList.add('is-open');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        lightbox.classList.remove('is-open');
        document.body.classList.remove('overflow-hidden');
    };

    const move = (direction) => {
        currentIndex = (currentIndex + direction + galleryItems.length) % galleryItems.length;
        render();
    };

    galleryItems.forEach((item, index) => {
        item.addEventListener('click', () => open(index));
    });

    lightbox.querySelector('[data-lightbox-close]')?.addEventListener('click', close);
    lightbox.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => move(-1));
    lightbox.querySelector('[data-lightbox-next]')?.addEventListener('click', () => move(1));
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowRight') {
            move(1);
        } else if (event.key === 'ArrowLeft') {
            move(-1);
        }
    });
}

const rsvpForm = document.getElementById('rsvp-form');

if (rsvpForm) {
    const statusInputs = rsvpForm.querySelectorAll('input[name="status"]');
    const attendeeField = rsvpForm.querySelector('[data-attendee-field]');
    const attendeeSelect = rsvpForm.querySelector('select[name="attendee_count"]');
    const successBox = document.getElementById('rsvp-success');
    const submitButton = rsvpForm.querySelector('button[type="submit"]');

    const syncAttendeeField = () => {
        const selected = rsvpForm.querySelector('input[name="status"]:checked')?.value;
        const attending = selected === 'attending';

        if (attendeeField) {
            attendeeField.classList.toggle('hidden', !attending);
        }

        if (attendeeSelect) {
            attendeeSelect.disabled = !attending;
        }
    };

    statusInputs.forEach((input) => input.addEventListener('change', syncAttendeeField));
    syncAttendeeField();

    rsvpForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (submitButton?.disabled) {
            return;
        }

        window.clearFormErrors?.(rsvpForm);
        submitButton && window.setLoading?.(submitButton, true, 'Mengirim...');

        try {
            const formData = new FormData(rsvpForm);
            const status = formData.get('status');

            const data = await window.api(rsvpForm.dataset.action, {
                method: 'POST',
                body: {
                    status,
                    attendee_count: status === 'attending' ? Number(formData.get('attendee_count') || 1) : 0,
                    message: formData.get('message') || null,
                },
            });

            if (successBox) {
                successBox.innerHTML = '';
                const title = document.createElement('p');
                title.className = 'font-serif text-lg text-ink';
                title.textContent = 'Konfirmasi tersimpan';
                const text = document.createElement('p');
                text.className = 'mt-1 text-sm text-cocoa';
                text.textContent = data.message;
                successBox.append(title, text);
                successBox.classList.remove('hidden');
            }

            window.toast?.(data.message, 'success');
        } catch (error) {
            window.applyFormErrors?.(rsvpForm, error.errors ?? {}, error.message);
            window.toast?.(error.message, 'error');
        } finally {
            submitButton && window.setLoading?.(submitButton, false);
        }
    });
}

document.querySelectorAll('[data-copy-text]').forEach((button) => {
    button.addEventListener('click', async () => {
        const value = button.getAttribute('data-copy-text');

        if (!value) {
            return;
        }

        try {
            await navigator.clipboard.writeText(value);
            button.classList.add('is-copied');
            const label = button.querySelector('[data-copy-label]');
            if (label) {
                const original = label.textContent;
                label.textContent = 'Tersalin';
                window.setTimeout(() => {
                    label.textContent = original;
                    button.classList.remove('is-copied');
                }, 1800);
            }
        } catch {
            window.toast?.('Gagal menyalin. Salin nomor secara manual.', 'error');
        }
    });
});

const revealTargets = document.querySelectorAll('[data-reveal]');

if ('IntersectionObserver' in window && revealTargets.length) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );

    revealTargets.forEach((target) => observer.observe(target));
} else {
    revealTargets.forEach((target) => target.classList.add('is-visible'));
}
