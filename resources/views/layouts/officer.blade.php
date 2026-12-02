<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Petugas') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="min-h-full bg-ivory pb-20 lg:pb-0">
    @include('layouts.partials.flash')

    <header class="sticky top-0 z-30 border-b border-line/70 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('officer.dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-champagne">
                    <x-icon name="scan-line" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <p class="font-serif text-base font-semibold leading-tight text-ink">Petugas Penerimaan</p>
                    <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Wedding Event</p>
                </div>
            </a>

            <nav class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('officer.dashboard') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition {{ request()->routeIs('officer.dashboard') ? 'bg-ink text-ivory' : 'text-cocoa hover:bg-cream/70' }}">
                    <x-icon name="layout-dashboard" class="h-4 w-4" />
                    Dashboard
                </a>
                <a href="{{ route('officer.scan.index') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition {{ request()->routeIs('officer.scan.*') ? 'bg-ink text-ivory' : 'text-cocoa hover:bg-cream/70' }}">
                    <x-icon name="scan" class="h-4 w-4" />
                    Scan QR
                </a>
                <a href="{{ route('officer.history.index') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition {{ request()->routeIs('officer.history.*') ? 'bg-ink text-ivory' : 'text-cocoa hover:bg-cream/70' }}">
                    <x-icon name="history" class="h-4 w-4" />
                    Riwayat
                </a>
            </nav>

            <div class="relative">
                <button type="button" class="flex items-center gap-2 rounded-full border border-line bg-white py-1.5 pl-1.5 pr-3 text-sm" data-dropdown-toggle>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ink text-[11px] font-semibold text-champagne">
                        {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                    </span>
                    <span class="hidden max-w-[120px] truncate text-[13px] font-medium text-cocoa sm:block">{{ auth()->user()->name }}</span>
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 text-muted" />
                </button>
                <div class="absolute right-0 z-40 mt-2 hidden w-56 rounded-xl border border-line bg-white p-1.5 shadow-xl" data-dropdown-menu>
                    <div class="border-b border-line/70 px-3 py-2">
                        <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-muted">Petugas</p>
                    </div>
                    <button type="button" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-cocoa transition hover:bg-cream/70" data-modal-open="password-modal">
                        <x-icon name="key-round" class="h-4 w-4" />
                        Ubah Password
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-danger transition hover:bg-danger-soft">
                            <x-icon name="log-out" class="h-4 w-4" />
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
        @yield('content')
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white/95 backdrop-blur lg:hidden">
        <div class="mx-auto grid max-w-md grid-cols-3">
            <a href="{{ route('officer.dashboard') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium {{ request()->routeIs('officer.dashboard') ? 'text-ink' : 'text-muted' }}">
                <x-icon name="layout-dashboard" class="h-5 w-5" />
                Dashboard
            </a>
            <a href="{{ route('officer.scan.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium {{ request()->routeIs('officer.scan.*') ? 'text-ink' : 'text-muted' }}">
                <x-icon name="scan" class="h-5 w-5" />
                Scan
            </a>
            <a href="{{ route('officer.history.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium {{ request()->routeIs('officer.history.*') ? 'text-ink' : 'text-muted' }}">
                <x-icon name="history" class="h-5 w-5" />
                Riwayat
            </a>
        </div>
    </nav>

    <x-modal id="password-modal" title="Ubah Password" size="sm" eyebrow="Keamanan Akun">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="label" for="current_password">Password Saat Ini</label>
                <input class="input" type="password" id="current_password" name="current_password" required autocomplete="current-password">
                @error('current_password') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="officer_new_password">Password Baru</label>
                <input class="input" type="password" id="officer_new_password" name="password" required autocomplete="new-password" minlength="8">
                <p class="hint">Minimal 8 karakter.</p>
            </div>
            <div>
                <label class="label" for="officer_password_confirmation">Konfirmasi Password Baru</label>
                <input class="input" type="password" id="officer_password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn-secondary" data-modal-close>Batal</button>
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4 w-4" />
                    Simpan
                </button>
            </div>
        </form>
    </x-modal>

    @include('layouts.partials.confirm-modal')
    @stack('modals')
    @stack('scripts')
</body>
</html>
