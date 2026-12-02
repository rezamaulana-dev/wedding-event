@php
    $mainPhoto = $event->main_photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($event->main_photo) : null;
    $groomPhoto = $event->groom_photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($event->groom_photo) : null;
    $bridePhoto = $event->bride_photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($event->bride_photo) : null;
    $overlayKey = $invitation ? 'wedding.invitation.'.$invitation->token : 'wedding.invitation.general';
    $rsvp = $guest?->rsvp;
    $selectedStatus = old('status', $rsvp?->status?->value ?? 'attending');
    $attendeeCount = old('attendee_count', $rsvp?->attendee_count ?? min(2, $guest?->guest_count ?? 2));
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f7efe3">
    <title>{{ $event->coupleNames() }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan pernikahan {{ $event->coupleNames() }} pada {{ $event->eventDateLabel() }}.">
    @vite(['resources/css/app.css', 'resources/css/invitation.css', 'resources/js/app.js', 'resources/js/invitation.js'])
    @fonts
</head>
<body class="inv-body">

<div id="flash-messages"
     data-success="{{ session('success') }}"
     data-error="{{ session('error') }}"
     data-info="{{ session('info') }}"></div>
<div id="toast-stack" class="pointer-events-none fixed right-4 top-4 z-[120] flex w-[min(92vw,360px)] flex-col gap-2"></div>

<div id="invitation-overlay"
     class="inv-overlay"
     data-overlay-key="{{ $overlayKey }}"
     @if ($mainPhoto) style="background-image: linear-gradient(rgba(247, 239, 227, 0.88), rgba(239, 226, 206, 0.94)), url('{{ $mainPhoto }}'); background-size: cover; background-position: center;" @endif>
    <div class="inv-overlay__inner">
        <p class="inv-overlay__eyebrow">The Wedding Of</p>
        <h1 class="inv-overlay__names">
            {{ $event->groomDisplayName() }} <em>&amp;</em> {{ $event->brideDisplayName() }}
        </h1>
        <p class="inv-overlay__date">{{ $event->eventDateLabel() }}</p>

        <div class="inv-overlay__guest">
            @if ($isPersonal)
                <span>Kepada Bapak / Ibu / Saudara/i</span>
                <strong>{{ $guest->name }}</strong>
                @if ($guest->guest_count > 1)
                    <small>Undangan berlaku untuk {{ $guest->guest_count }} orang</small>
                @endif
            @else
                <span>Undangan Pernikahan</span>
                <strong>{{ $event->coupleNames() }}</strong>
                <small>Silakan buka undangan untuk melihat detail acara</small>
            @endif
        </div>

        <button type="button" id="invitation-open" class="inv-button">
            Buka Undangan
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
    </div>
</div>

@auth
    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('officer.dashboard') }}"
       class="fixed left-4 top-4 z-[80] inline-flex items-center gap-2 rounded-full border border-champagne/50 bg-white/90 px-4 py-2 text-xs font-medium text-cocoa shadow-sm backdrop-blur transition hover:bg-white">
        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
        Kembali ke Dashboard
    </a>
@endauth

<main>
    <section class="inv-hero">
        @if ($mainPhoto)
            <div class="inv-hero__image">
                <img src="{{ $mainPhoto }}" alt="{{ $event->coupleNames() }}">
            </div>
            <div class="inv-hero__content">
                <p class="inv-hero__eyebrow">We Are Getting Married</p>
                <h2 class="inv-hero__names">
                    {{ $event->groomDisplayName() }}
                    <em>&amp;</em>
                    {{ $event->brideDisplayName() }}
                </h2>
                <div class="inv-hero__divider">
                    <i data-lucide="heart" class="h-4 w-4"></i>
                </div>
                <p class="inv-hero__date">{{ $event->eventDateShort() }}</p>
            </div>
        @else
            <div class="inv-hero__pattern"></div>
            <div class="inv-hero__content inv-hero__content--dark">
                <p class="inv-hero__eyebrow">We Are Getting Married</p>
                <h2 class="inv-hero__names">
                    {{ $event->groomDisplayName() }}
                    <em>&amp;</em>
                    {{ $event->brideDisplayName() }}
                </h2>
                <div class="inv-hero__divider">
                    <i data-lucide="heart" class="h-4 w-4"></i>
                </div>
                <p class="inv-hero__date">{{ $event->eventDateShort() }}</p>
            </div>
        @endif

        <div class="inv-hero__scroll">
            <span></span>
            Scroll
        </div>
    </section>

    <section class="inv-section inv-section--ivory">
        <div class="inv-shell inv-shell--narrow" data-reveal>
            <span class="inv-ornament">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
            </span>
            <p class="inv-quote mt-8">
                &ldquo;Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri,
                supaya kamu dapat ketenangan hati dan menjadikan kasih sayang di antara kamu.&rdquo;
                <cite>QS. Ar-Rum: 21</cite>
            </p>
        </div>
    </section>

    <section class="inv-section inv-section--cream">
        <div class="inv-shell">
            <div data-reveal>
                <span class="inv-eyebrow">Bride &amp; Groom</span>
                <h2 class="inv-heading">Kedua Mempelai</h2>
                <p class="inv-subheading">
                    Dengan penuh rasa syukur, kami bermaksud menyelenggarakan pernikahan putra-putri kami.
                </p>
            </div>

            <div class="inv-couple">
                <article class="inv-couple__person" data-reveal>
                    @if ($groomPhoto)
                        <div class="inv-couple__photo">
                            <img src="{{ $groomPhoto }}" alt="{{ $event->groom_name }}">
                        </div>
                    @else
                        <div class="inv-couple__photo inv-couple__photo--placeholder">
                            {{ \Illuminate\Support\Str::substr($event->groomDisplayName(), 0, 1) }}
                        </div>
                    @endif
                    <h3 class="inv-couple__name">{{ $event->groom_name }}</h3>
                    <span class="inv-couple__nickname">{{ $event->groomDisplayName() }}</span>
                    @if ($event->groom_parents)
                        <p class="inv-couple__parents">
                            <span class="inv-couple__parent-label">Putra dari</span>
                            {{ $event->groom_parents }}
                        </p>
                    @endif
                </article>

                <div class="inv-couple__amp" data-reveal>&amp;</div>

                <article class="inv-couple__person" data-reveal>
                    @if ($bridePhoto)
                        <div class="inv-couple__photo">
                            <img src="{{ $bridePhoto }}" alt="{{ $event->bride_name }}">
                        </div>
                    @else
                        <div class="inv-couple__photo inv-couple__photo--placeholder">
                            {{ \Illuminate\Support\Str::substr($event->brideDisplayName(), 0, 1) }}
                        </div>
                    @endif
                    <h3 class="inv-couple__name">{{ $event->bride_name }}</h3>
                    <span class="inv-couple__nickname">{{ $event->brideDisplayName() }}</span>
                    @if ($event->bride_parents)
                        <p class="inv-couple__parents">
                            <span class="inv-couple__parent-label">Putri dari</span>
                            {{ $event->bride_parents }}
                        </p>
                    @endif
                </article>
            </div>
        </div>
    </section>

    <section class="inv-section inv-section--ivory">
        <div class="inv-shell" data-reveal>
            <span class="inv-eyebrow">Save The Date</span>
            <h2 class="inv-heading">{{ $event->eventDateLabel() }}</h2>
            <p class="inv-subheading">Kami menantikan kehadiran Anda di hari istimewa kami.</p>

            <div id="invitation-countdown" class="inv-countdown" data-target="{{ $event->countdownTargetIso() }}">
                <div class="inv-countdown__box">
                    <span class="inv-countdown__value" data-countdown="days">00</span>
                    <span class="inv-countdown__label">Hari</span>
                </div>
                <div class="inv-countdown__box">
                    <span class="inv-countdown__value" data-countdown="hours">00</span>
                    <span class="inv-countdown__label">Jam</span>
                </div>
                <div class="inv-countdown__box">
                    <span class="inv-countdown__value" data-countdown="minutes">00</span>
                    <span class="inv-countdown__label">Menit</span>
                </div>
                <div class="inv-countdown__box">
                    <span class="inv-countdown__value" data-countdown="seconds">00</span>
                    <span class="inv-countdown__label">Detik</span>
                </div>
            </div>
        </div>
    </section>

    <section class="inv-section inv-section--cream">
        <div class="inv-shell">
            <div data-reveal>
                <span class="inv-eyebrow">The Celebration</span>
                <h2 class="inv-heading">Rangkaian Acara</h2>
                <p class="inv-subheading">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
            </div>

            <div class="inv-events">
                <article class="inv-event-card" data-reveal>
                    <span class="inv-event-card__icon">
                        <i data-lucide="heart-handshake" class="h-5 w-5"></i>
                    </span>
                    <h3 class="inv-event-card__title">Akad Nikah</h3>
                    <div class="inv-event-card__schedule">
                        <strong>{{ $event->akadTimeLabel() ? $event->akadTimeLabel().' WIB' : 'Segera diinformasikan' }}</strong>
                        <span>{{ $event->eventDateLabel() }}</span>
                    </div>
                    <p class="inv-event-card__place">
                        <strong>{{ $event->venue ?: 'Lokasi acara' }}</strong>
                        {{ $event->address }}
                    </p>
                </article>

                <article class="inv-event-card" data-reveal>
                    <span class="inv-event-card__icon">
                        <i data-lucide="glass-water" class="h-5 w-5"></i>
                    </span>
                    <h3 class="inv-event-card__title">Resepsi</h3>
                    <div class="inv-event-card__schedule">
                        <strong>{{ $event->receptionTimeLabel() ? $event->receptionTimeLabel().' WIB' : 'Segera diinformasikan' }}</strong>
                        <span>{{ $event->eventDateLabel() }}</span>
                    </div>
                    <p class="inv-event-card__place">
                        <strong>{{ $event->venue ?: 'Lokasi acara' }}</strong>
                        {{ $event->address }}
                    </p>
                    @if ($event->mapsLink())
                        <a class="inv-event-card__link" href="{{ $event->mapsLink() }}" target="_blank" rel="noopener noreferrer">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            Lihat Lokasi
                        </a>
                    @endif
                </article>
            </div>
        </div>
    </section>

    @if ($event->photos->isNotEmpty())
        <section class="inv-section inv-section--ivory">
            <div class="inv-shell">
                <div data-reveal>
                    <span class="inv-eyebrow">Our Moments</span>
                    <h2 class="inv-heading">Galeri</h2>
                    <p class="inv-subheading">Setiap momen adalah cerita yang kami syukuri.</p>
                </div>

                <div class="inv-gallery">
                    @foreach ($event->photos as $photo)
                        <button type="button"
                                class="inv-gallery__item"
                                data-gallery-item
                                data-src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->path) }}"
                                data-caption="{{ $photo->caption }}"
                                aria-label="Lihat foto {{ $loop->iteration }}">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->path) }}"
                                 alt="{{ $photo->caption ?: 'Foto pernikahan '.$loop->iteration }}"
                                 loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="inv-section inv-section--cream">
        <div class="inv-shell" data-reveal>
            <span class="inv-eyebrow">RSVP</span>
            <h2 class="inv-heading">Konfirmasi Kehadiran</h2>
            <p class="inv-subheading">
                @if ($isPersonal)
                    Mohon konfirmasi kehadiran Anda agar kami dapat mempersiapkan penyambutan yang terbaik.
                @else
                    Silakan gunakan tautan undangan pribadi Anda untuk mengirim konfirmasi kehadiran.
                @endif
            </p>

            @if ($isPersonal)
                <form id="rsvp-form" class="inv-rsvp" method="POST" action="{{ route('invitation.rsvp', $invitation->token) }}" data-action="{{ route('invitation.rsvp', $invitation->token) }}">
                    @csrf
                    <div id="rsvp-success" class="inv-success {{ $rsvp ? '' : 'hidden' }}">
                        @if ($rsvp)
                            <p class="font-serif text-lg text-ink">Konfirmasi tersimpan</p>
                            <p class="mt-1 text-sm text-cocoa">
                                Anda telah mengonfirmasi {{ $rsvp->status->label() }}
                                @if ($rsvp->status === \App\Enums\RsvpStatus::Attending)
                                    untuk {{ $rsvp->attendee_count }} orang
                                @endif
                                .
                            </p>
                        @endif
                    </div>

                    <div class="inv-rsvp__status">
                        <label class="inv-rsvp__option">
                            <input type="radio" name="status" value="attending" @checked($selectedStatus === 'attending')>
                            <i data-lucide="check" class="h-4 w-4"></i>
                            Hadir
                        </label>
                        <label class="inv-rsvp__option">
                            <input type="radio" name="status" value="not_attending" @checked($selectedStatus === 'not_attending')>
                            <i data-lucide="x" class="h-4 w-4"></i>
                            Tidak Hadir
                        </label>
                    </div>

                    <div class="inv-rsvp__field" data-attendee-field>
                        <label class="inv-rsvp__label" for="attendee_count">Jumlah Orang yang Hadir</label>
                        <select class="inv-select" id="attendee_count" name="attendee_count">
                            @for ($count = 1; $count <= max(1, $guest->guest_count); $count++)
                                <option value="{{ $count }}" @selected((int) $attendeeCount === $count)>{{ $count }} orang</option>
                            @endfor
                        </select>
                        <p class="mt-1 text-xs text-muted">Undangan berlaku untuk {{ $guest->guest_count }} orang.</p>
                        @error('attendee_count') <p class="inv-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="inv-rsvp__field">
                        <label class="inv-rsvp__label" for="rsvp_message">Ucapan &amp; Doa</label>
                        <textarea class="inv-textarea" id="rsvp_message" name="message" placeholder="Tuliskan ucapan dan doa untuk kedua mempelai...">{{ old('message', $rsvp->message ?? '') }}</textarea>
                        @error('message') <p class="inv-error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="inv-button mt-6 w-full">
                        <i data-lucide="send" class="h-4 w-4"></i>
                        Kirim Konfirmasi
                    </button>
                </form>
            @endif
        </div>
    </section>

    @if ($event->hasGiftInformation())
        <section class="inv-section inv-section--ink">
            <div class="inv-shell" data-reveal>
                <span class="inv-eyebrow">Wedding Gift</span>
                <h2 class="inv-heading" style="color: #f7f0e4;">Tanda Kasih</h2>
                <p class="inv-subheading">{{ $event->gift_note ?: 'Doa dan kehadiran Anda adalah hadiah terindah bagi kami.' }}</p>

                <div class="inv-gift">
                    <div class="inv-gift__card">
                        <p class="inv-gift__bank">{{ $event->bank_name }}</p>
                        <p class="inv-gift__number">{{ $event->bank_account_number }}</p>
                        <p class="inv-gift__holder">a.n. {{ $event->bank_account_name }}</p>
                        <button type="button"
                                class="inv-button inv-button--ghost inv-gift__copy"
                                data-copy-text="{{ $event->bank_account_number }}">
                            <i data-lucide="copy" class="h-4 w-4"></i>
                            <span data-copy-label>Salin Nomor Rekening</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="inv-closing">
        <span class="inv-floral inv-floral--tl"></span>
        <span class="inv-floral inv-floral--br"></span>

        <div class="inv-shell inv-shell--narrow" data-reveal>
            <span class="inv-eyebrow">Thank You</span>
            <h2 class="inv-closing__names">
                {{ $event->groomDisplayName() }} <em>&amp;</em> {{ $event->brideDisplayName() }}
            </h2>
            <p class="inv-closing__text">
                Merupakan suatu kebahagiaan dan kehormatan bagi kami, apabila Bapak/Ibu/Saudara/i berkenan hadir
                untuk memberikan doa restu kepada kedua mempelai.
            </p>
            <p class="inv-closing__text">
                Atas kehadiran serta doa restunya, kami mengucapkan terima kasih.
            </p>
            <p class="inv-closing__footer">
                &copy; {{ date('Y') }} {{ $event->coupleNames() }}
            </p>
        </div>
    </section>
</main>

<div id="lightbox" class="inv-lightbox" role="dialog" aria-modal="true" aria-label="Galeri foto">
    <button type="button" class="inv-lightbox__button inv-lightbox__button--close" data-lightbox-close aria-label="Tutup galeri">
        <i data-lucide="x" class="h-5 w-5"></i>
    </button>
    <button type="button" class="inv-lightbox__button inv-lightbox__button--prev" data-lightbox-prev aria-label="Foto sebelumnya">
        <i data-lucide="chevron-left" class="h-5 w-5"></i>
    </button>
    <button type="button" class="inv-lightbox__button inv-lightbox__button--next" data-lightbox-next aria-label="Foto berikutnya">
        <i data-lucide="chevron-right" class="h-5 w-5"></i>
    </button>

    <figure class="inv-lightbox__figure">
        <img src="" alt="" data-lightbox-image>
        <figcaption>
            <p class="inv-lightbox__caption" data-lightbox-caption></p>
            <p class="inv-lightbox__counter" data-lightbox-counter></p>
        </figcaption>
    </figure>
</div>

</body>
</html>
