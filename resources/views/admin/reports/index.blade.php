@extends('layouts.admin')

@section('title', 'Laporan Kehadiran')

@section('content')
    <x-page-header
        eyebrow="Rekapitulasi"
        title="Laporan Kehadiran"
        subtitle="Ringkasan kehadiran tamu beserta riwayat check-in yang dapat diekspor ke CSV."
    >
        <a href="{{ route('admin.reports.export', $filters) }}" class="btn-gold btn-sm">
            <x-icon name="file-down" class="h-4 w-4" />
            Ekspor CSV
        </a>
    </x-page-header>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Tamu" :value="number_format($summary['total_guests'], 0, ',', '.')" icon="users" tone="champagne" :hint="number_format($summary['invited_persons'], 0, ',', '.').' orang diundang'" />
        <x-stat-card label="Tamu Hadir" :value="number_format($summary['attended'], 0, ',', '.')" icon="user-check" tone="success" :hint="number_format($summary['attended_persons'], 0, ',', '.').' orang hadir'" />
        <x-stat-card label="Belum Hadir" :value="number_format($summary['not_attended'], 0, ',', '.')" icon="user-x" tone="warning" hint="Tamu yang belum check-in" />
        <x-stat-card label="Persentase Kehadiran" :value="$summary['attendance_percentage'].'%'" icon="file-bar-chart" tone="info" :hint="$summary['rsvp_attending'].' RSVP hadir'" />
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-[1fr_360px]">
        <div class="card card-body">
            <h2 class="text-lg font-semibold text-ink">Ringkasan RSVP</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-line/70 bg-ivory/60 p-4">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-muted">Total Konfirmasi</p>
                    <p class="mt-1.5 font-serif text-2xl font-semibold text-ink">{{ $summary['rsvp_total'] }}</p>
                </div>
                <div class="rounded-xl border border-success/20 bg-success-soft p-4">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-success">Hadir</p>
                    <p class="mt-1.5 font-serif text-2xl font-semibold text-success">{{ $summary['rsvp_attending'] }}</p>
                </div>
                <div class="rounded-xl border border-danger/20 bg-danger-soft p-4">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-danger">Tidak Hadir</p>
                    <p class="mt-1.5 font-serif text-2xl font-semibold text-danger">{{ $summary['rsvp_total'] - $summary['rsvp_attending'] }}</p>
                </div>
            </div>

            <div class="mt-5">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-muted">Kehadiran tamu</span>
                    <span class="font-semibold text-ink">{{ $summary['attendance_percentage'] }}%</span>
                </div>
                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-cream">
                    <div class="h-full rounded-full bg-success" style="width: {{ min(100, $summary['attendance_percentage']) }}%"></div>
                </div>
                <p class="mt-2 text-xs text-muted">
                    {{ number_format($summary['attended_persons'], 0, ',', '.') }} dari {{ number_format($summary['invited_persons'], 0, ',', '.') }} orang yang diundang telah hadir.
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <div class="border-b border-line/70 px-5 py-4">
                <h2 class="text-lg font-semibold text-ink">Performa Petugas</h2>
                <p class="text-xs text-muted">Berdasarkan jumlah check-in yang diproses.</p>
            </div>

            @if ($officers->isEmpty())
                <x-empty-state icon="user-cog" title="Belum ada data petugas" />
            @else
                <ul class="divide-y divide-line/70">
                    @foreach ($officers as $officer)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cream text-[11px] font-semibold text-cocoa">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($officer->name, 0, 1)) }}
                            </span>
                            <span class="min-w-0 flex-1 truncate text-sm text-ink">{{ $officer->name }}</span>
                            <span class="badge-neutral">{{ $officer->check_ins_count }} check-in</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="mt-4 card card-body">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.9fr_0.8fr_0.8fr_1fr_auto]">
            <div>
                <label class="label" for="q">Cari Tamu</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input class="input pl-9" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, email, atau telepon">
                </div>
            </div>
            <div>
                <label class="label" for="attendance">Status Kehadiran</label>
                <select class="select" id="attendance" name="attendance">
                    <option value="">Semua</option>
                    <option value="attended" @selected(($filters['attendance'] ?? '') === 'attended')>Sudah hadir</option>
                    <option value="not_attended" @selected(($filters['attendance'] ?? '') === 'not_attended')>Belum hadir</option>
                </select>
            </div>
            <div>
                <label class="label" for="date_from">Dari Tanggal</label>
                <input class="input" type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div>
                <label class="label" for="date_to">Sampai Tanggal</label>
                <input class="input" type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div>
                <label class="label" for="officer_id">Petugas</label>
                <select class="select" id="officer_id" name="officer_id">
                    <option value="">Semua petugas</option>
                    @foreach ($officerOptions as $officer)
                        <option value="{{ $officer->id }}" @selected((string) ($filters['officer_id'] ?? '') === (string) $officer->id)>{{ $officer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Filter
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-wrap mt-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line/70 px-5 py-4">
            <div>
                <h2 class="text-lg font-semibold text-ink">Riwayat Check-in</h2>
                <p class="text-xs text-muted">Data sesuai filter yang diterapkan.</p>
            </div>
            <a href="{{ route('admin.reports.export', $filters) }}" class="btn-secondary btn-sm">
                <x-icon name="file-spreadsheet" class="h-3.5 w-3.5" />
                Unduh CSV
            </a>
        </div>

        @if ($checkIns->isEmpty())
            <x-empty-state icon="history" title="Belum ada riwayat check-in" description="Riwayat check-in tamu akan tampil di sini setelah pemindaian QR." />
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tamu</th>
                            <th>Jumlah</th>
                            <th>Waktu Check-in</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($checkIns as $checkIn)
                            <tr>
                                <td class="text-muted">{{ $checkIns->firstItem() + $loop->index }}</td>
                                <td>
                                    <p class="font-medium text-ink">{{ $checkIn->guest?->name ?? 'Tamu dihapus' }}</p>
                                    <p class="text-xs text-muted">{{ $checkIn->guest?->email ?: $checkIn->guest?->phone ?: '-' }}</p>
                                </td>
                                <td>{{ $checkIn->guest?->guest_count ?? 0 }} orang</td>
                                <td class="whitespace-nowrap">{{ $checkIn->checked_in_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td>{{ $checkIn->officer?->name ?? 'Tidak tercatat' }}</td>
                                <td><x-badge tone="success" icon="check">Hadir</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line/70 px-4 py-3">
                {{ $checkIns->links() }}
            </div>
        @endif
    </div>
@endsection
