@php
    $invitation = $guest->invitation;
@endphp

<div class="space-y-5">
    <div class="flex items-start gap-4">
        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-cream font-serif text-xl font-semibold text-cocoa">
            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($guest->name, 0, 1)) }}
        </span>
        <div class="min-w-0 flex-1">
            <h3 class="text-xl font-semibold text-ink">{{ $guest->name }}</h3>
            <p class="text-sm text-muted">{{ $guest->email ?: 'Email belum diisi' }} · {{ $guest->phone ?: 'Telepon belum diisi' }}</p>
            <div class="mt-2 flex flex-wrap gap-1.5">
                <x-badge :tone="$guest->attendance_status->tone()">{{ $guest->attendance_status->label() }}</x-badge>
                @if ($guest->rsvp_status)
                    <x-badge :tone="$guest->rsvp_status->tone()">RSVP: {{ $guest->rsvp_status->label() }}</x-badge>
                @endif
                @if ($invitation)
                    <x-badge :tone="$invitation->status->tone()">{{ $invitation->status->label() }}</x-badge>
                @endif
            </div>
        </div>
    </div>

    <dl class="grid gap-3 rounded-xl border border-line/70 bg-ivory/60 p-4 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-[11px] uppercase tracking-wide text-muted">Jumlah Diundang</dt>
            <dd class="mt-0.5 font-medium text-ink">{{ $guest->guest_count }} orang</dd>
        </div>
        <div>
            <dt class="text-[11px] uppercase tracking-wide text-muted">Waktu Check-in</dt>
            <dd class="mt-0.5 font-medium text-ink">
                {{ $guest->checked_in_at?->translatedFormat('d M Y, H:i') ?? 'Belum check-in' }}
            </dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-[11px] uppercase tracking-wide text-muted">Alamat</dt>
            <dd class="mt-0.5 text-ink">{{ $guest->address ?: 'Alamat belum diisi' }}</dd>
        </div>
        @if ($guest->checkIn?->officer)
            <div class="sm:col-span-2">
                <dt class="text-[11px] uppercase tracking-wide text-muted">Petugas Check-in</dt>
                <dd class="mt-0.5 text-ink">{{ $guest->checkIn->officer->name }}</dd>
            </div>
        @endif
    </dl>

    @if ($invitation)
        <div class="flex flex-col gap-4 rounded-xl border border-line/70 p-4 sm:flex-row sm:items-center">
            <div class="qr-frame mx-auto w-36 shrink-0 sm:mx-0">
                <img src="{{ route('admin.guests.qr', $guest) }}?v={{ optional($invitation->updated_at)->timestamp }}"
                     alt="QR Code {{ $guest->name }}"
                     class="h-full w-full"
                     loading="lazy">
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Tautan Undangan</p>
                <div class="mt-1 flex items-start gap-2">
                    <p class="min-w-0 flex-1 break-all rounded-lg bg-cream/60 px-2.5 py-1.5 font-mono text-[11px] text-cocoa">{{ $invitation->publicUrl() }}</p>
                    <button type="button" class="btn-icon shrink-0" data-copy="{{ $invitation->publicUrl() }}" title="Salin tautan">
                        <x-icon name="copy" class="h-3.5 w-3.5" />
                    </button>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                        <x-icon name="external-link" class="h-3.5 w-3.5" />
                        Buka Undangan
                    </a>
                    <a href="{{ route('admin.guests.qr.download', $guest) }}" class="btn-secondary btn-sm">
                        <x-icon name="download" class="h-3.5 w-3.5" />
                        Unduh QR
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-line/70 p-4">
            <h4 class="flex items-center gap-2 text-sm font-semibold text-ink">
                <x-icon name="quote" class="h-4 w-4 text-champagne" />
                Ucapan &amp; Doa
            </h4>
            <p class="mt-2 text-sm leading-relaxed text-cocoa">
                {{ $guest->rsvp?->message ?: 'Tamu belum mengirimkan ucapan.' }}
            </p>
        </div>

        <div class="rounded-xl border border-line/70 p-4">
            <h4 class="flex items-center gap-2 text-sm font-semibold text-ink">
                <x-icon name="mail" class="h-4 w-4 text-champagne" />
                Riwayat Email
            </h4>
            @if ($guest->emailLogs->isEmpty())
                <p class="mt-2 text-sm text-muted">Belum ada email terkirim.</p>
            @else
                <ul class="mt-2 space-y-2">
                    @foreach ($guest->emailLogs->take(4) as $log)
                        <li class="flex items-center justify-between gap-2 text-xs">
                            <span class="text-muted">{{ $log->created_at?->translatedFormat('d M Y, H:i') }}</span>
                            <x-badge :tone="$log->status === 'success' ? 'success' : 'danger'">
                                {{ $log->status === 'success' ? 'Terkirim' : 'Gagal' }}
                            </x-badge>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
