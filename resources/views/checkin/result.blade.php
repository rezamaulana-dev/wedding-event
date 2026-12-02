@php
    $state = $result['state'];
    $guest = $result['guest'] ?? null;
    $invitation = $result['invitation'] ?? null;
    $checkIn = $result['check_in'] ?? null;
    $event = \App\Models\Event::current();
@endphp

@if ($state === 'valid')
    <div class="rounded-2xl border border-success/25 bg-white p-5 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-success-soft text-success">
                <x-icon name="badge-check" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-success">Undangan Valid</p>
                <h3 class="mt-1 truncate text-xl font-serif font-semibold text-ink">{{ $guest->name }}</h3>
                <p class="text-sm text-muted">{{ $result['message'] }}</p>
            </div>
        </div>

        <dl class="mt-5 grid grid-cols-2 gap-3 rounded-xl bg-ivory p-4 text-sm">
            <div>
                <dt class="text-[11px] uppercase tracking-wide text-muted">Jumlah Diundang</dt>
                <dd class="mt-0.5 font-semibold text-ink">{{ $guest->guest_count }} orang</dd>
            </div>
            <div>
                <dt class="text-[11px] uppercase tracking-wide text-muted">Konfirmasi RSVP</dt>
                <dd class="mt-0.5 font-semibold text-ink">{{ $guest->rsvp?->status?->label() ?? 'Belum konfirmasi' }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-[11px] uppercase tracking-wide text-muted">Acara</dt>
                <dd class="mt-0.5 font-medium text-ink">{{ $event->eventDateLabel() }} · {{ $event->venue ?: 'Lokasi belum diatur' }}</dd>
            </div>
        </dl>

        <button type="button"
                class="btn-primary mt-5 w-full py-3"
                data-checkin-confirm
                data-token="{{ $invitation->token }}">
            <x-icon name="user-check" class="h-4 w-4" />
            Konfirmasi Check-in
        </button>
    </div>
@elseif ($state === 'checked_in')
    <div class="rounded-2xl border border-success/25 bg-success-soft/60 p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-success text-white">
                <x-icon name="check" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-success">Check-in Berhasil</p>
                <h3 class="mt-1 text-xl font-serif font-semibold text-ink">{{ $guest?->name }}</h3>
                <p class="text-sm text-cocoa">{{ $result['message'] }}</p>
                @if ($checkIn)
                    <p class="mt-2 text-xs text-muted">
                        {{ $guest?->guest_count }} orang · tercatat {{ $checkIn->checked_in_at->translatedFormat('d M Y, H:i') }}
                        @if ($checkIn->officer) · oleh {{ $checkIn->officer->name }} @endif
                    </p>
                @endif
            </div>
        </div>
    </div>
@elseif ($state === 'already')
    <div class="rounded-2xl border border-warning/30 bg-warning-soft/60 p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-warning text-white">
                <x-icon name="clock" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-warning">Sudah Check-in</p>
                <h3 class="mt-1 text-xl font-serif font-semibold text-ink">{{ $guest?->name }}</h3>
                <p class="text-sm text-cocoa">{{ $result['message'] }}</p>
                @if ($checkIn)
                    <dl class="mt-3 grid gap-1 rounded-lg bg-white/70 p-3 text-xs text-cocoa">
                        <div class="flex justify-between gap-3"><dt class="text-muted">Waktu check-in</dt><dd class="font-medium">{{ $checkIn->checked_in_at->translatedFormat('d M Y, H:i:s') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">Petugas</dt><dd class="font-medium">{{ $checkIn->officer?->name ?? 'Tidak tercatat' }}</dd></div>
                    </dl>
                @endif
            </div>
        </div>
    </div>
@elseif ($state === 'inactive')
    <div class="rounded-2xl border border-danger/25 bg-danger-soft/70 p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-danger text-white">
                <x-icon name="ban" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-danger">Undangan Tidak Aktif</p>
                <h3 class="mt-1 text-xl font-serif font-semibold text-ink">{{ $guest?->name ?? 'Undangan tidak dikenal' }}</h3>
                <p class="text-sm text-cocoa">{{ $result['message'] }}</p>
                <p class="mt-2 text-xs text-muted">Hubungi admin untuk mengaktifkan kembali undangan ini.</p>
            </div>
        </div>
    </div>
@else
    <div class="rounded-2xl border border-danger/25 bg-danger-soft/70 p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-danger text-white">
                <x-icon name="circle-x" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-danger">QR Tidak Valid</p>
                <h3 class="mt-1 text-xl font-serif font-semibold text-ink">Undangan tidak terdaftar</h3>
                <p class="text-sm text-cocoa">{{ $result['message'] }}</p>
                <p class="mt-2 text-xs text-muted">Pastikan QR yang dipindai adalah QR undangan dari acara ini.</p>
            </div>
        </div>
    </div>
@endif
