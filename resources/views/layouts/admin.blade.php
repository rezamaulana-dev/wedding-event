<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="min-h-full bg-ivory">
    @include('layouts.partials.flash')
    @include('layouts.partials.admin-sidebar')
    <div class="fixed inset-0 z-30 hidden bg-ink/40 backdrop-blur-[1px] lg:hidden" data-sidebar-backdrop></div>

    <main id="app-main" class="min-h-screen transition-all duration-300 lg:pl-[272px]">
        @include('layouts.partials.topbar')
        <div class="mx-auto w-full max-w-[1400px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @yield('content')
        </div>
    </main>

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
                <label class="label" for="new_password">Password Baru</label>
                <div class="relative">
                    <input class="input pr-11" type="password" id="new_password" name="password" required autocomplete="new-password" minlength="8">
                    <button type="button" class="absolute inset-y-0 right-2 my-auto flex h-8 w-8 items-center justify-center text-muted hover:text-cocoa" data-password-toggle="#new_password" aria-label="Tampilkan password">
                        <x-icon name="eye" class="h-4 w-4" />
                    </button>
                </div>
                <p class="hint">Minimal 8 karakter.</p>
            </div>
            <div>
                <label class="label" for="password_confirmation">Konfirmasi Password Baru</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn-secondary" data-modal-close>Batal</button>
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4 w-4" />
                    Simpan Password
                </button>
            </div>
        </form>
    </x-modal>

    @include('layouts.partials.confirm-modal')
    @stack('modals')
    @stack('scripts')
</body>
</html>
