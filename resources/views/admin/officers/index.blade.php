@extends('layouts.admin')

@section('title', 'Data Petugas')

@section('content')
    <div id="officers-page"
         data-store-url="{{ route('admin.officers.store') }}"
         data-update-url="{{ route('admin.officers.update', ['user' => '__ID__']) }}"
         data-delete-url="{{ route('admin.officers.destroy', ['user' => '__ID__']) }}"
         data-toggle-url="{{ route('admin.officers.toggle', ['user' => '__ID__']) }}">

        <x-page-header
            eyebrow="Akses Petugas"
            title="Data Petugas"
            subtitle="Kelola akun petugas yang bertugas memindai QR dan mencatat kehadiran tamu."
        >
            <button type="button" class="btn-gold btn-sm" data-officer-create>
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Petugas
            </button>
        </x-page-header>

        <section class="grid gap-3 sm:grid-cols-3">
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Total Petugas</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ number_format($stats['total'], 0, ',', '.') }}</p>
            </div>
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Aktif</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-success">{{ number_format($stats['active'], 0, ',', '.') }}</p>
            </div>
            <div class="card card-body">
                <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Nonaktif</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-danger">{{ number_format($stats['inactive'], 0, ',', '.') }}</p>
            </div>
        </section>

        <form method="GET" action="{{ route('admin.officers.index') }}" class="mt-4 card card-body">
            <div class="grid gap-3 sm:grid-cols-[1fr_200px_auto]">
                <div>
                    <label class="label" for="q">Cari Petugas</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input class="input pl-9" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau email petugas">
                    </div>
                </div>
                <div>
                    <label class="label" for="status">Status Akun</label>
                    <select class="select" id="status" name="status">
                        <option value="">Semua</option>
                        <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                        <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">
                        <x-icon name="filter" class="h-4 w-4" />
                        Filter
                    </button>
                    <a href="{{ route('admin.officers.index') }}" class="btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="table-wrap mt-4">
            @if ($officers->isEmpty())
                <x-empty-state icon="user-cog" title="Belum ada petugas" description="Tambahkan akun petugas agar dapat memindai QR tamu di lokasi acara.">
                    <button type="button" class="btn-primary btn-sm" data-officer-create>
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Petugas
                    </button>
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th>Petugas</th>
                                <th>Status</th>
                                <th>Check-in Hari Ini</th>
                                <th>Total Check-in</th>
                                <th>Login Terakhir</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($officers as $officer)
                                @php
                                    $payload = [
                                        'id' => $officer->id,
                                        'name' => $officer->name,
                                        'email' => $officer->email,
                                        'is_active' => $officer->is_active,
                                    ];
                                @endphp
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-cream text-xs font-semibold text-cocoa">
                                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($officer->name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="font-medium text-ink">{{ $officer->name }}</p>
                                                <p class="text-xs text-muted">{{ $officer->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <x-badge :tone="$officer->is_active ? 'success' : 'danger'">
                                            {{ $officer->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td>{{ $officer->today_check_ins_count }}</td>
                                    <td class="font-medium text-ink">{{ $officer->check_ins_count }}</td>
                                    <td class="whitespace-nowrap text-sm text-muted">
                                        {{ $officer->last_login_at?->translatedFormat('d M Y, H:i') ?? 'Belum pernah' }}
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" class="btn-icon" title="Edit petugas" data-officer-edit='@json($payload)'>
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            <button type="button" class="btn-icon {{ $officer->is_active ? 'text-warning' : 'text-success' }}"
                                                    title="{{ $officer->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                                    data-officer-toggle="{{ $officer->id }}"
                                                    data-officer-name="{{ $officer->name }}"
                                                    data-officer-active="{{ $officer->is_active ? '1' : '0' }}">
                                                <x-icon :name="$officer->is_active ? 'user-x' : 'user-check'" class="h-4 w-4" />
                                            </button>
                                            <button type="button" class="btn-icon text-danger hover:border-danger/40 hover:bg-danger-soft" title="Hapus petugas"
                                                    data-officer-delete="{{ $officer->id }}"
                                                    data-officer-name="{{ $officer->name }}">
                                                <x-icon name="trash-2" class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-line/70 px-4 py-3">
                    {{ $officers->links() }}
                </div>
            @endif
        </div>
    </div>

    <x-modal id="officer-modal" title="Formulir Petugas" size="md" eyebrow="Akun Petugas">
        <form id="officer-form" method="POST" action="{{ route('admin.officers.store') }}" class="space-y-4" data-validate>
            @csrf
            <input type="hidden" name="_method" value="POST" data-method-field>

            <div data-field>
                <label class="label" for="officer-name">Nama Petugas <span class="text-danger">*</span></label>
                <input class="input" type="text" id="officer-name" name="name" required maxlength="120" placeholder="Nama lengkap petugas">
            </div>
            <div data-field>
                <label class="label" for="officer-email">Email <span class="text-danger">*</span></label>
                <input class="input" type="email" id="officer-email" name="email" required maxlength="190" placeholder="petugas@email.com">
            </div>
            <div data-field>
                <label class="label" for="officer-password">Password <span class="text-danger" data-password-required>*</span></label>
                <div class="relative">
                    <input class="input pr-11" type="password" id="officer-password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
                    <button type="button" class="absolute inset-y-0 right-2 my-auto flex h-8 w-8 items-center justify-center text-muted hover:text-cocoa" data-password-toggle="#officer-password" aria-label="Tampilkan password">
                        <x-icon name="eye" class="h-4 w-4" />
                    </button>
                </div>
                <p class="hint" data-password-hint>Wajib diisi untuk akun baru.</p>
            </div>
            <div data-field>
                <label class="label" for="officer-password-confirmation">Konfirmasi Password</label>
                <input class="input" type="password" id="officer-password-confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
            <label class="flex items-center gap-2.5 text-sm text-cocoa">
                <input type="checkbox" name="is_active" value="1" id="officer-active" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne" checked>
                Akun aktif dan dapat login
            </label>

            <div class="hidden rounded-lg border border-danger/20 bg-danger-soft px-3 py-2 text-sm text-danger" data-error-box></div>

            <div class="flex flex-col-reverse gap-2 border-t border-line/70 pt-4 sm:flex-row sm:justify-end">
                <button type="button" class="btn-secondary" data-modal-close>Batal</button>
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4 w-4" />
                    Simpan Petugas
                </button>
            </div>
        </form>
    </x-modal>

    @push('scripts')
        @vite('resources/js/officers.js')
    @endpush
@endsection
