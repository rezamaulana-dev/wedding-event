@extends('layouts.admin')

@section('title', 'Riwayat Email')

@section('content')
    <x-page-header
        eyebrow="Log Pengiriman"
        title="Riwayat Email Undangan"
        subtitle="Setiap upaya pengiriman undangan dicatat, termasuk kegagalan beserta pesan errornya."
    >
        <a href="{{ route('admin.invitations.index') }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke Undangan
        </a>
    </x-page-header>

    <section class="grid gap-3 sm:grid-cols-3">
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Total Email</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ number_format($stats['total'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Berhasil</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-success">{{ number_format($stats['success'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Gagal</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-danger">{{ number_format($stats['failed'], 0, ',', '.') }}</p>
        </div>
    </section>

    <form method="GET" action="{{ route('admin.email-logs.index') }}" class="mt-4 card card-body">
        <div class="grid gap-3 sm:grid-cols-[1fr_200px_auto]">
            <div>
                <label class="label" for="q">Cari Email atau Tamu</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input class="input pl-9" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Alamat email atau nama tamu">
                </div>
            </div>
            <div>
                <label class="label" for="status">Status</label>
                <select class="select" id="status" name="status">
                    <option value="">Semua</option>
                    <option value="success" @selected(($filters['status'] ?? '') === 'success')>Berhasil</option>
                    <option value="failed" @selected(($filters['status'] ?? '') === 'failed')>Gagal</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Filter
                </button>
                <a href="{{ route('admin.email-logs.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-wrap mt-4">
        @if ($logs->isEmpty())
            <x-empty-state icon="mail-open" title="Belum ada riwayat email" description="Riwayat pengiriman akan muncul setelah Anda mengirim undangan." />
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Pengiriman</th>
                            <th>Tamu</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap text-sm text-cocoa">
                                    {{ $log->created_at?->translatedFormat('d M Y') }}
                                    <span class="block text-xs text-muted">{{ $log->created_at?->format('H:i:s') }}</span>
                                </td>
                                <td class="font-medium text-ink">{{ $log->guest?->name ?? 'Tamu dihapus' }}</td>
                                <td class="text-sm text-cocoa">{{ $log->email }}</td>
                                <td class="max-w-[220px] truncate text-sm text-muted">{{ $log->subject }}</td>
                                <td>
                                    <x-badge :tone="$log->status === 'success' ? 'success' : 'danger'">
                                        {{ $log->status === 'success' ? 'Berhasil' : 'Gagal' }}
                                    </x-badge>
                                </td>
                                <td class="max-w-[280px] text-xs text-muted">
                                    {{ $log->error_message ? \Illuminate\Support\Str::limit($log->error_message, 90) : ($log->sent_at?->translatedFormat('d M Y, H:i') ?? '-') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line/70 px-4 py-3">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
