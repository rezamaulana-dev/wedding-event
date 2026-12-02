@extends('layouts.officer')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-champagne">Penerimaan Tamu</p>
            <h1 class="text-2xl font-semibold text-ink sm:text-[28px]">Selamat bertugas, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $event->coupleNames() }} · {{ $event->eventDateLabel() }}</p>
        </div>
        <a href="{{ route('officer.scan.index') }}" class="btn-gold">
            <x-icon name="scan-line" class="h-4 w-4" />
            Mulai Scan
        </a>
    </div>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Tamu" :value="number_format($stats['total_guests'], 0, ',', '.')" icon="users" tone="champagne" hint="{{ number_format($stats['invited_persons'], 0, ',', '.') }} orang diundang" />
        <x-stat-card label="Sudah Hadir" :value="number_format($stats['attended_guests'], 0, ',', '.')" icon="user-check" tone="success" :hint="number_format($stats['attended_persons'], 0, ',', '.').' orang hadir'" />
        <x-stat-card label="Check-in Saya" :value="number_format($myTotalCheckIns, 0, ',', '.')" icon="badge-check" tone="info" :hint="$myTodayCheckIns->count().' check-in hari ini'" />
        <x-stat-card label="Belum Hadir" :value="number_format($stats['not_attended_guests'], 0, ',', '.')" icon="clock" tone="warning" hint="Tamu yang belum check-in" />
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="card card-body">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-ink">Progres Kehadiran</h2>
                <span class="badge-success">
                    {{ $stats['total_guests'] > 0 ? round(($stats['attended_guests'] / $stats['total_guests']) * 100, 1) : 0 }}%
                </span>
            </div>

            <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-cream">
                <div class="h-full rounded-full bg-success"
                     style="width: {{ $stats['total_guests'] > 0 ? min(100, round(($stats['attended_guests'] / $stats['total_guests']) * 100, 1)) : 0 }}%"></div>
            </div>
            <p class="mt-3 text-sm text-muted">
                {{ $stats['attended_guests'] }} dari {{ $stats['total_guests'] }} tamu sudah check-in.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-line/70 bg-ivory/70 p-4">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-muted">Check-in Hari Ini</p>
                    <p class="mt-1.5 font-serif text-2xl font-semibold text-ink">{{ $stats['today_check_ins'] }}</p>
                </div>
                <div class="rounded-xl border border-line/70 bg-ivory/70 p-4">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-muted">RSVP Hadir</p>
                    <p class="mt-1.5 font-serif text-2xl font-semibold text-ink">{{ $stats['rsvp_attending'] }}</p>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-info/20 bg-info-soft px-4 py-3">
                <p class="flex items-start gap-2 text-xs leading-relaxed text-info">
                    <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0" />
                    Pastikan QR yang dipindai berasal dari undangan acara ini. Sistem menolak check-in ganda secara otomatis.
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-5 py-4">
                <h2 class="text-lg font-semibold text-ink">Check-in Saya Hari Ini</h2>
                <a href="{{ route('officer.history.index') }}" class="text-xs font-medium text-champagne hover:text-cocoa">Riwayat</a>
            </div>

            @if ($myTodayCheckIns->isEmpty())
                <x-empty-state icon="scan-line" title="Belum ada check-in hari ini" description="Mulai scan QR undangan untuk mencatat kehadiran tamu.">
                    <a href="{{ route('officer.scan.index') }}" class="btn-primary btn-sm">
                        <x-icon name="camera" class="h-4 w-4" />
                        Buka Scanner
                    </a>
                </x-empty-state>
            @else
                <ul class="divide-y divide-line/70">
                    @foreach ($myTodayCheckIns as $checkIn)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-success-soft text-success">
                                <x-icon name="user-check" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-ink">{{ $checkIn->guest?->name }}</p>
                                <p class="text-xs text-muted">{{ $checkIn->checked_in_at?->translatedFormat('H:i') }} WIB</p>
                            </div>
                            <span class="badge-success">{{ $checkIn->guest?->guest_count ?? 0 }} org</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection
