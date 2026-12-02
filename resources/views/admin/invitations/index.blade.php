@extends('layouts.admin')

@section('title', 'Undangan')

@section('content')
    <div id="invitations-page"
         data-send-url="{{ route('admin.invitations.send', ['guest' => '__ID__']) }}"
         data-bulk-url="{{ route('admin.invitations.bulk-send') }}"
         data-cancel-url="{{ route('admin.invitations.cancel', ['invitation' => '__ID__']) }}"
         data-reactivate-url="{{ route('admin.invitations.reactivate', ['invitation' => '__ID__']) }}">

        <x-page-header
            eyebrow="Distribusi Undangan"
            title="Undangan Digital"
            subtitle="Kirim undangan personal melalui email, pantau status pengiriman, dan kelola akses tamu."
        >
            <a href="{{ route('admin.email-logs.index') }}" class="btn-secondary btn-sm">
                <x-icon name="mail-open" class="h-4 w-4" />
                Riwayat Email
            </a>
        </x-page-header>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Total Undangan" :value="number_format($stats['total'], 0, ',', '.')" icon="mail" tone="champagne" />
            <x-stat-card label="Terkirim" :value="number_format($stats['sent'], 0, ',', '.')" icon="send" tone="success" :hint="$emailStats['success'].' email sukses'" />
            <x-stat-card label="Belum Terkirim" :value="number_format($stats['pending'], 0, ',', '.')" icon="clock" tone="warning" hint="Siap dikirim kapan saja" />
            <x-stat-card label="Gagal / Batal" :value="number_format($stats['failed'] + $stats['cancelled'], 0, ',', '.')" icon="triangle-alert" tone="danger" :hint="$stats['failed'].' gagal · '.$stats['cancelled'].' dibatalkan'" />
        </section>

        <form method="GET" action="{{ route('admin.invitations.index') }}" class="mt-4 card card-body">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_auto]">
                <div>
                    <label class="label" for="q">Cari Tamu</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input class="input pl-9" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, email, atau telepon tamu">
                    </div>
                </div>
                <div>
                    <label class="label" for="status">Status Undangan</label>
                    <select class="select" id="status" name="status">
                        <option value="">Semua status</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Belum terkirim</option>
                        <option value="sent" @selected(($filters['status'] ?? '') === 'sent')>Terkirim</option>
                        <option value="failed" @selected(($filters['status'] ?? '') === 'failed')>Gagal</option>
                        <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="delivery">Pengiriman</label>
                    <select class="select" id="delivery" name="delivery">
                        <option value="">Semua</option>
                        <option value="sent" @selected(($filters['delivery'] ?? '') === 'sent')>Sudah dikirim</option>
                        <option value="unsent" @selected(($filters['delivery'] ?? '') === 'unsent')>Belum dikirim</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">
                        <x-icon name="filter" class="h-4 w-4" />
                        Filter
                    </button>
                    <a href="{{ route('admin.invitations.index') }}" class="btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="table-wrap mt-4">
            @if ($invitations->isEmpty())
                <x-empty-state icon="mail" title="Belum ada undangan" description="Tambahkan tamu terlebih dahulu, undangan dan QR akan dibuat otomatis.">
                    <a href="{{ route('admin.guests.index') }}" class="btn-primary btn-sm">
                        <x-icon name="users" class="h-4 w-4" />
                        Kelola Data Tamu
                    </a>
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th class="w-10">
                                    <input type="checkbox" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne" data-select-all aria-label="Pilih semua undangan">
                                </th>
                                <th>Tamu</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Dikirim</th>
                                <th>Kehadiran</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invitations as $invitation)
                                @php $guest = $invitation->guest; @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne"
                                               value="{{ $guest?->id }}"
                                               data-select-item
                                               @disabled($invitation->status === \App\Enums\InvitationStatus::Cancelled)
                                               aria-label="Pilih undangan {{ $guest?->name }}">
                                    </td>
                                    <td>
                                        <p class="font-medium text-ink">{{ $guest?->name ?? 'Tamu dihapus' }}</p>
                                        <p class="text-xs text-muted">{{ $guest?->guest_count ?? 0 }} orang · {{ $guest?->phone ?: 'tanpa telepon' }}</p>
                                    </td>
                                    <td class="text-sm text-cocoa">{{ $guest?->email ?: '-' }}</td>
                                    <td>
                                        <x-badge :tone="$invitation->status->tone()">{{ $invitation->status->label() }}</x-badge>
                                        @if ($invitation->isExpired())
                                            <p class="mt-1 text-[11px] text-danger">Kedaluwarsa</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-cocoa">
                                        {{ $invitation->sent_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td>
                                        <x-badge :tone="$invitation->checkIn ? 'success' : 'neutral'">
                                            {{ $invitation->checkIn ? 'Sudah check-in' : 'Belum check-in' }}
                                        </x-badge>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1">
                                            @if ($guest)
                                                <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener" class="btn-icon" title="Buka undangan">
                                                    <x-icon name="external-link" class="h-4 w-4" />
                                                </a>
                                                <button type="button" class="btn-icon" title="Kirim ulang undangan"
                                                        data-send-invitation="{{ $guest->id }}"
                                                        data-guest-name="{{ $guest->name }}">
                                                    <x-icon name="send" class="h-4 w-4" />
                                                </button>
                                            @endif

                                            @if ($invitation->status === \App\Enums\InvitationStatus::Cancelled)
                                                <button type="button" class="btn-icon text-success hover:border-success/40 hover:bg-success-soft" title="Aktifkan kembali"
                                                        data-reactivate-invitation="{{ $invitation->id }}" data-guest-name="{{ $guest?->name }}">
                                                    <x-icon name="refresh-cw" class="h-4 w-4" />
                                                </button>
                                            @else
                                                <button type="button" class="btn-icon text-danger hover:border-danger/40 hover:bg-danger-soft" title="Batalkan undangan"
                                                        data-cancel-invitation="{{ $invitation->id }}" data-guest-name="{{ $guest?->name }}"
                                                        @disabled($invitation->checkIn)>
                                                    <x-icon name="ban" class="h-4 w-4" />
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-line/70 px-4 py-3">
                    {{ $invitations->links() }}
                </div>
            @endif
        </div>

        <div id="invitation-bulk-bar" class="fixed inset-x-0 bottom-0 z-40 hidden border-t border-line bg-white/95 px-4 py-3 shadow-[0_-10px_30px_-20px_rgba(42,36,31,0.5)] backdrop-blur lg:pl-[288px]">
            <div class="mx-auto flex max-w-[1400px] flex-wrap items-center gap-3">
                <p class="text-sm font-medium text-ink"><span id="invitation-bulk-count">0</span> undangan dipilih</p>
                <div class="ml-auto flex flex-wrap gap-2">
                    <button type="button" class="btn-secondary btn-sm" data-bulk-clear>Batal</button>
                    <button type="button" class="btn-gold btn-sm" data-bulk-send>
                        <x-icon name="send" class="h-3.5 w-3.5" />
                        Kirim Undangan
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/invitations.js')
    @endpush
@endsection
