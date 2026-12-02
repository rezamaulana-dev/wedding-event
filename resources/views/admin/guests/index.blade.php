@extends('layouts.admin')

@section('title', 'Data Tamu')

@section('content')
    <div id="guests-page"
         data-index-url="{{ route('admin.guests.index') }}"
         data-store-url="{{ route('admin.guests.store') }}"
         data-show-url="{{ route('admin.guests.show', ['guest' => '__ID__']) }}"
         data-update-url="{{ route('admin.guests.update', ['guest' => '__ID__']) }}"
         data-delete-url="{{ route('admin.guests.destroy', ['guest' => '__ID__']) }}"
         data-send-url="{{ route('admin.invitations.send', ['guest' => '__ID__']) }}"
         data-qr-url="{{ route('admin.guests.qr', ['guest' => '__ID__']) }}"
         data-qr-download-url="{{ route('admin.guests.qr.download', ['guest' => '__ID__']) }}"
         data-regenerate-url="{{ route('admin.guests.qr.regenerate', ['guest' => '__ID__']) }}"
         data-bulk-url="{{ route('admin.guests.bulk') }}">

        <x-page-header
            eyebrow="Manajemen Tamu"
            title="Data Tamu"
            subtitle="Kelola daftar tamu, jumlah undangan, dan status kehadiran dalam satu tempat."
        >
            <button type="button" class="btn-gold btn-sm" data-guest-create>
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Tamu
            </button>
        </x-page-header>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Total Tamu</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-ink" data-guest-summary="total">{{ number_format($summary['total'], 0, ',', '.') }}</p>
            </div>
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Sudah Hadir</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-success" data-guest-summary="attended">{{ number_format($summary['attended'], 0, ',', '.') }}</p>
            </div>
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Belum Hadir</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-warning" data-guest-summary="not_attended">{{ number_format($summary['not_attended'], 0, ',', '.') }}</p>
            </div>
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Undangan Terkirim</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-info" data-guest-summary="sent">{{ number_format($summary['sent'], 0, ',', '.') }}</p>
            </div>
        </section>

        <form id="guest-filters" class="mt-4 card card-body" data-filters>
            <div class="grid gap-3 lg:grid-cols-[1.4fr_1fr_1fr_1fr_1fr]">
                <div>
                    <label class="label" for="guest-search">Cari Tamu</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input class="input pl-9" type="search" id="guest-search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, email, atau telepon" data-live-search>
                    </div>
                </div>
                <div>
                    <label class="label" for="filter-invitation">Status Undangan</label>
                    <select class="select" id="filter-invitation" name="invitation_status">
                        <option value="">Semua status</option>
                        <option value="pending" @selected(($filters['invitation_status'] ?? '') === 'pending')>Belum terkirim</option>
                        <option value="sent" @selected(($filters['invitation_status'] ?? '') === 'sent')>Terkirim</option>
                        <option value="failed" @selected(($filters['invitation_status'] ?? '') === 'failed')>Gagal</option>
                        <option value="cancelled" @selected(($filters['invitation_status'] ?? '') === 'cancelled')>Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="filter-attendance">Kehadiran</label>
                    <select class="select" id="filter-attendance" name="attendance">
                        <option value="">Semua</option>
                        <option value="attended" @selected(($filters['attendance'] ?? '') === 'attended')>Sudah hadir</option>
                        <option value="not_attended" @selected(($filters['attendance'] ?? '') === 'not_attended')>Belum hadir</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="filter-rsvp">RSVP</label>
                    <select class="select" id="filter-rsvp" name="rsvp">
                        <option value="">Semua</option>
                        <option value="pending" @selected(($filters['rsvp'] ?? '') === 'pending')>Belum konfirmasi</option>
                        <option value="attending" @selected(($filters['rsvp'] ?? '') === 'attending')>Hadir</option>
                        <option value="not_attending" @selected(($filters['rsvp'] ?? '') === 'not_attending')>Tidak hadir</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="filter-sort">Urutkan</label>
                    <select class="select" id="filter-sort" name="sort">
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nama A-Z</option>
                        <option value="checked_in" @selected(($filters['sort'] ?? '') === 'checked_in')>Waktu check-in</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn-primary btn-sm">
                    <x-icon name="filter" class="h-3.5 w-3.5" />
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.guests.index') }}" class="btn-secondary btn-sm" data-filter-reset>
                    <x-icon name="rotate-ccw" class="h-3.5 w-3.5" />
                    Reset
                </a>
                <span class="ml-auto inline-flex items-center gap-1.5 text-xs text-muted">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-success"></span>
                    Pencarian otomatis aktif
                </span>
            </div>
        </form>

        <div class="table-wrap mt-4">
            <div id="guest-results">
                @include('admin.guests._results', ['guests' => $guests])
            </div>
        </div>
    </div>

    <div id="guest-bulk-bar" class="fixed inset-x-0 bottom-0 z-40 hidden border-t border-line bg-white/95 px-4 py-3 shadow-[0_-10px_30px_-20px_rgba(42,36,31,0.5)] backdrop-blur lg:pl-[288px]">
        <div class="mx-auto flex max-w-[1400px] flex-wrap items-center gap-3">
            <p class="text-sm font-medium text-ink"><span id="guest-bulk-count">0</span> tamu dipilih</p>
            <div class="ml-auto flex flex-wrap gap-2">
                <button type="button" class="btn-secondary btn-sm" data-bulk-clear>Batal</button>
                <button type="button" class="btn-secondary btn-sm" data-bulk-send>
                    <x-icon name="send" class="h-3.5 w-3.5" />
                    Kirim Undangan
                </button>
                <button type="button" class="btn-danger btn-sm" data-bulk-delete>
                    <x-icon name="trash-2" class="h-3.5 w-3.5" />
                    Hapus Terpilih
                </button>
            </div>
        </div>
    </div>

    <x-modal id="guest-modal" title="Formulir Tamu" size="lg" eyebrow="Data Tamu">
        <form id="guest-form" method="POST" action="{{ route('admin.guests.store') }}" class="space-y-4" data-validate>
            @csrf
            <input type="hidden" name="_method" value="POST" data-method-field>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2" data-field>
                    <label class="label" for="guest-name">Nama Tamu <span class="text-danger">*</span></label>
                    <input class="input" type="text" id="guest-name" name="name" required maxlength="120" placeholder="Contoh: Bapak Andi Wijaya">
                </div>
                <div data-field>
                    <label class="label" for="guest-email">Email</label>
                    <input class="input" type="email" id="guest-email" name="email" maxlength="190" placeholder="tamu@email.com">
                </div>
                <div data-field>
                    <label class="label" for="guest-phone">Telepon</label>
                    <input class="input" type="number" id="guest-phone" name="phone" maxlength="30" placeholder="08xxxxxxxxxx">
                </div>
                <div data-field>
                    <label class="label" for="guest-count">Jumlah Diundang <span class="text-danger">*</span></label>
                    <input class="input" type="number" id="guest-count" name="guest_count" min="1" max="20" value="1" required>
                    <p class="hint">Jumlah orang yang tercakup dalam satu undangan.</p>
                </div>
                <div data-field>
                    <label class="label" for="guest-rsvp">Status RSVP</label>
                    <select class="select" id="guest-rsvp" name="rsvp_status">
                        <option value="pending">Belum konfirmasi</option>
                        <option value="attending">Hadir</option>
                        <option value="not_attending">Tidak hadir</option>
                    </select>
                </div>
                <div class="sm:col-span-2" data-field>
                    <label class="label" for="guest-address">Alamat</label>
                    <textarea class="textarea" id="guest-address" name="address" maxlength="500" placeholder="Alamat lengkap tamu (opsional)"></textarea>
                </div>
            </div>

            <div class="hidden rounded-lg border border-danger/20 bg-danger-soft px-3 py-2 text-sm text-danger" data-error-box></div>

            <div class="flex flex-col-reverse gap-2 border-t border-line/70 pt-4 sm:flex-row sm:justify-end">
                <button type="button" class="btn-secondary" data-modal-close>Batal</button>
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4 w-4" />
                    Simpan Tamu
                </button>
            </div>
        </form>
    </x-modal>

    <x-modal id="guest-detail-modal" title="Detail Tamu" size="lg" eyebrow="Informasi">
        <div id="guest-detail-content">
            <div class="flex items-center justify-center py-10 text-muted">
                <span class="h-5 w-5 animate-spin rounded-full border-2 border-current border-t-transparent"></span>
            </div>
        </div>
    </x-modal>

    <x-modal id="guest-qr-modal" title="QR Code Undangan" size="sm" eyebrow="Akses Tamu">
        <div class="text-center">
            <div class="qr-frame mx-auto w-full max-w-[260px]">
                <img id="guest-qr-image" src="" alt="QR Code undangan" class="h-full w-full">
            </div>
            <p id="guest-qr-name" class="mt-4 font-serif text-xl font-semibold text-ink"></p>
            <p class="mt-1 text-sm text-muted">Tunjukkan QR ini kepada petugas saat tiba di lokasi acara.</p>
            <p class="mt-2 text-xs text-muted">Satu QR hanya dapat digunakan satu kali.</p>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-center">
                <a id="guest-qr-download" href="#" class="btn-primary btn-sm">
                    <x-icon name="download" class="h-3.5 w-3.5" />
                    Unduh QR
                </a>
                <button type="button" id="guest-qr-regenerate" class="btn-secondary btn-sm">
                    <x-icon name="refresh-cw" class="h-3.5 w-3.5" />
                    Buat Ulang
                </button>
            </div>
        </div>
    </x-modal>

    @push('scripts')
        @vite('resources/js/guests.js')
    @endpush
@endsection
