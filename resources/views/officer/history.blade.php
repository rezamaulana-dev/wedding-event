@extends('layouts.officer')

@section('title', 'Riwayat Check-in')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-champagne">Histori Penerimaan</p>
            <h1 class="text-2xl font-semibold text-ink sm:text-[28px]">Riwayat Check-in</h1>
            <p class="mt-1 text-sm text-muted">Daftar tamu yang telah Anda proses, lengkap dengan waktu check-in.</p>
        </div>
        <a href="{{ route('officer.scan.index') }}" class="btn-gold btn-sm">
            <x-icon name="scan-line" class="h-4 w-4" />
            Scan Lagi
        </a>
    </div>

    <section class="grid gap-3 sm:grid-cols-3">
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Check-in Saya</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ number_format($summary['my_total'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Hari Ini</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-success">{{ number_format($summary['my_today'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Total Seluruh Petugas</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-info">{{ number_format($summary['all_total'], 0, ',', '.') }}</p>
        </div>
    </section>

    <form method="GET" action="{{ route('officer.history.index') }}" class="mt-4 card card-body">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_180px_190px_auto]">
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
                <label class="label" for="scope">Tampilkan</label>
                <select class="select" id="scope" name="scope">
                    <option value="mine" @selected(($filters['scope'] ?? 'mine') === 'mine')>Check-in saya</option>
                    <option value="all" @selected(($filters['scope'] ?? 'mine') === 'all')>Semua petugas</option>
                </select>
            </div>
            <div>
                <label class="label" for="date">Tanggal</label>
                <input class="input" type="date" id="date" name="date" value="{{ $filters['date'] ?? '' }}">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Filter
                </button>
                <a href="{{ route('officer.history.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-wrap mt-4">
        @if ($checkIns->isEmpty())
            <x-empty-state icon="history" title="Belum ada riwayat check-in" description="Riwayat akan muncul setelah Anda memproses tamu melalui scanner." />
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Nama Tamu</th>
                            <th>Jumlah</th>
                            <th>Waktu Check-in</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($checkIns as $checkIn)
                            <tr>
                                <td>
                                    <p class="font-medium text-ink">{{ $checkIn->guest?->name ?? 'Tamu dihapus' }}</p>
                                    <p class="text-xs text-muted">{{ $checkIn->guest?->phone ?: $checkIn->guest?->email ?: '-' }}</p>
                                </td>
                                <td>{{ $checkIn->guest?->guest_count ?? 0 }} orang</td>
                                <td class="whitespace-nowrap">{{ $checkIn->checked_in_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td>{{ $checkIn->officer?->name ?? '-' }}</td>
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
