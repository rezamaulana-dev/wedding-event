@extends('layouts.admin')

@section('title', 'Aktivitas')

@section('content')
    @php
        $actionLabels = [
            'login' => 'Login',
            'guest_created' => 'Tamu Ditambahkan',
            'guest_updated' => 'Tamu Diperbarui',
            'guest_deleted' => 'Tamu Dihapus',
            'guest_checked_in' => 'Check-in Tamu',
            'invitation_sent' => 'Undangan Dikirim',
            'invitation_failed' => 'Pengiriman Gagal',
            'invitation_cancelled' => 'Undangan Dibatalkan',
            'invitation_reactivated' => 'Undangan Diaktifkan',
            'rsvp_submitted' => 'RSVP Diterima',
            'officer_created' => 'Petugas Ditambahkan',
            'officer_updated' => 'Petugas Diperbarui',
            'officer_deleted' => 'Petugas Dihapus',
            'event_updated' => 'Event Diperbarui',
            'password_changed' => 'Password Diubah',
        ];
        $actionTones = [
            'login' => 'info',
            'guest_created' => 'success',
            'guest_updated' => 'info',
            'guest_deleted' => 'danger',
            'guest_checked_in' => 'success',
            'invitation_sent' => 'success',
            'invitation_failed' => 'danger',
            'invitation_cancelled' => 'warning',
            'invitation_reactivated' => 'info',
            'rsvp_submitted' => 'success',
            'officer_created' => 'success',
            'officer_updated' => 'info',
            'officer_deleted' => 'danger',
            'event_updated' => 'info',
            'password_changed' => 'warning',
        ];
    @endphp

    <x-page-header
        eyebrow="Jejak Sistem"
        title="Log Aktivitas"
        subtitle="Catatan kronologis seluruh tindakan admin dan petugas di dalam sistem."
    />

    <form method="GET" action="{{ route('admin.activity.index') }}" class="card card-body">
        <div class="grid gap-3 sm:grid-cols-[1fr_240px_auto]">
            <div>
                <label class="label" for="action">Jenis Aktivitas</label>
                <select class="select" id="action" name="action">
                    <option value="">Semua aktivitas</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>
                            {{ $actionLabels[$action] ?? \Illuminate\Support\Str::headline($action) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Filter
                </button>
                <a href="{{ route('admin.activity.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-wrap mt-4">
        @if ($logs->isEmpty())
            <x-empty-state icon="activity" title="Belum ada aktivitas" description="Aktivitas pengguna akan tercatat otomatis di halaman ini." />
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap text-sm">
                                    <span class="block text-ink">{{ $log->created_at?->translatedFormat('d M Y') }}</span>
                                    <span class="text-xs text-muted">{{ $log->created_at?->format('H:i:s') }} · {{ $log->created_at?->diffForHumans() }}</span>
                                </td>
                                <td>
                                    <p class="text-sm font-medium text-ink">{{ $log->user?->name ?? 'Sistem' }}</p>
                                    <p class="text-xs text-muted">{{ $log->user?->email ?? '—' }}</p>
                                </td>
                                <td>
                                    <x-badge :tone="$actionTones[$log->action] ?? 'neutral'">
                                        {{ $actionLabels[$log->action] ?? \Illuminate\Support\Str::headline($log->action) }}
                                    </x-badge>
                                </td>
                                <td class="max-w-[360px] text-sm text-cocoa">{{ $log->description }}</td>
                                <td class="font-mono text-xs text-muted">{{ $log->ip_address ?: '-' }}</td>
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
