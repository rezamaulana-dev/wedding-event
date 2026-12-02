@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-page-header
        eyebrow="Ringkasan Acara"
        title="Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}"
        subtitle="Pantau kehadiran tamu, status undangan, dan aktivitas acara secara real-time."
    >
        <a href="{{ route('admin.scan.index') }}" class="btn-gold btn-sm">
            <x-icon name="scan-line" class="h-4 w-4" />
            Mulai Scan QR
        </a>
        <a href="{{ route('admin.guests.index') }}" class="btn-secondary btn-sm">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah Tamu
        </a>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Tamu" :value="number_format($stats['total_guests'], 0, ',', '.')" icon="users" tone="champagne" hint="{{ number_format($stats['invited_persons'], 0, ',', '.') }} orang diundang" />
        <x-stat-card label="Sudah Hadir" :value="number_format($stats['attended_guests'], 0, ',', '.')" icon="user-check" tone="success" :hint="number_format($stats['attended_persons'], 0, ',', '.').' orang hadir'" />
        <x-stat-card label="Belum Hadir" :value="number_format($stats['not_attended_guests'], 0, ',', '.')" icon="clock" tone="warning" hint="Menunggu check-in di lokasi" />
        <x-stat-card label="Undangan Terkirim" :value="number_format($invitationStats['sent'], 0, ',', '.')" icon="mail" tone="info" :hint="$invitationStats['pending'].' belum terkirim'" />
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="card card-body lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Kehadiran Tujuh Hari Terakhir</h2>
                    <p class="mt-0.5 text-sm text-muted">Jumlah tamu yang melakukan check-in per hari.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn-ghost btn-sm">
                    Lihat laporan
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @php
                $maxCount = max(1, (int) $chart->max('count'));
            @endphp

            <div class="mt-8 flex h-48 items-end gap-2 sm:gap-4">
                @foreach ($chart as $point)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-cocoa">{{ $point['count'] }}</span>
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-champagne/40 to-champagne transition group-hover:from-champagne/60"
                                 style="height: {{ $point['count'] > 0 ? max(6, round(($point['count'] / $maxCount) * 100)) : 2 }}%"></div>
                        </div>
                        <span class="text-[10px] font-medium uppercase tracking-wide text-muted">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-ink">Progres Kehadiran</h2>
                <span class="badge-success">{{ $attendancePercentage }}%</span>
            </div>

            <div class="mt-5">
                <div class="h-2.5 overflow-hidden rounded-full bg-cream">
                    <div class="h-full rounded-full bg-success transition-all" style="width: {{ min(100, $attendancePercentage) }}%"></div>
                </div>
                <div class="mt-3 flex items-center justify-between text-sm">
                    <span class="text-muted">{{ $stats['attended_guests'] }} dari {{ $stats['total_guests'] }} tamu</span>
                    <span class="font-semibold text-ink">{{ $attendancePercentage }}%</span>
                </div>
            </div>

            <dl class="mt-6 space-y-3 border-t border-line/70 pt-4 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><x-icon name="calendar-check" class="h-4 w-4" /> Check-in hari ini</dt>
                    <dd class="font-semibold text-ink">{{ $stats['today_check_ins'] }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><x-icon name="check-circle-2" class="h-4 w-4" /> RSVP hadir</dt>
                    <dd class="font-semibold text-ink">{{ $stats['rsvp_attending'] }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><x-icon name="circle-x" class="h-4 w-4" /> RSVP tidak hadir</dt>
                    <dd class="font-semibold text-ink">{{ $stats['rsvp_not_attending'] }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><x-icon name="triangle-alert" class="h-4 w-4" /> Email gagal</dt>
                    <dd class="font-semibold text-ink">{{ $invitationStats['failed'] }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-2">
        <div class="table-wrap">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-5 py-4">
                <h2 class="text-lg font-semibold text-ink">Check-in Terbaru</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-medium text-champagne hover:text-cocoa">Semua</a>
            </div>

            @if ($recentCheckIns->isEmpty())
                <x-empty-state icon="scan-line" title="Belum ada check-in" description="Check-in tamu akan muncul di sini setelah QR dipindai." />
            @else
                <ul class="divide-y divide-line/70">
                    @foreach ($recentCheckIns as $checkIn)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-success-soft text-success">
                                <x-icon name="user-check" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-ink">{{ $checkIn->guest?->name ?? 'Tamu dihapus' }}</p>
                                <p class="text-xs text-muted">
                                    {{ $checkIn->checked_in_at?->translatedFormat('d M Y, H:i') }} · {{ $checkIn->officer?->name ?? 'Petugas' }}
                                </p>
                            </div>
                            <span class="badge-success">{{ $checkIn->guest?->guest_count ?? 0 }} org</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-5 py-4">
                <h2 class="text-lg font-semibold text-ink">Aktivitas Terakhir</h2>
                <a href="{{ route('admin.activity.index') }}" class="text-xs font-medium text-champagne hover:text-cocoa">Semua</a>
            </div>

            @if ($activities->isEmpty())
                <x-empty-state icon="activity" title="Belum ada aktivitas" />
            @else
                <ul class="divide-y divide-line/70">
                    @foreach ($activities as $activity)
                        <li class="flex items-start gap-3 px-5 py-3.5">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cream text-cocoa">
                                <x-icon name="activity" class="h-3.5 w-3.5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-ink">{{ $activity->description }}</p>
                                <p class="mt-0.5 text-[11px] text-muted">
                                    {{ $activity->user?->name ?? 'Sistem' }} · {{ $activity->created_at?->diffForHumans() }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    @if ($latestRsvps->isNotEmpty())
        <section class="mt-4 card card-body">
            <h2 class="text-lg font-semibold text-ink">Ucapan &amp; Doa Terbaru</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($latestRsvps as $rsvp)
                    <figure class="rounded-xl border border-line/70 bg-ivory/70 p-4">
                        <blockquote class="text-sm leading-relaxed text-cocoa">&ldquo;{{ $rsvp->message }}&rdquo;</blockquote>
                        <figcaption class="mt-3 flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-ink">{{ $rsvp->guest?->name ?? 'Tamu' }}</span>
                            <x-badge :tone="$rsvp->status->tone()">{{ $rsvp->status->label() }}</x-badge>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
@endsection
