@php
    $event = \App\Models\Event::current();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="min-h-full bg-ivory">
    @include('layouts.partials.flash')

    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden overflow-hidden bg-ink lg:block">
            @if ($event->main_photo)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->main_photo) }}" alt="{{ $event->coupleNames() }}" class="absolute inset-0 h-full w-full object-cover opacity-70">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/40 to-ink/10"></div>

            <div class="relative flex h-full flex-col justify-between p-12">
                <div class="flex items-center gap-3 text-ivory">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl border border-ivory/20 bg-white/10 backdrop-blur">
                        <x-icon name="heart" class="h-5 w-5 text-champagne" />
                    </span>
                    <div>
                        <p class="font-serif text-xl font-semibold">Wedding Event</p>
                        <p class="text-[10px] uppercase tracking-[0.25em] text-champagne">Management System</p>
                    </div>
                </div>

                <div class="max-w-md">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-champagne">Elegant Invitation Suite</p>
                    <h1 class="mt-4 font-serif text-5xl font-medium leading-[1.05] text-ivory">
                        Kelola undangan, tamu, dan momen bahagia dalam satu tempat.
                    </h1>
                    <p class="mt-5 text-sm leading-relaxed text-ivory/70">
                        Undangan personal, QR check-in, RSVP, dan laporan kehadiran untuk hari istimewa Anda.
                    </p>
                    <div class="mt-8 flex items-center gap-4 text-sm text-ivory/80">
                        <span class="h-px w-10 bg-champagne"></span>
                        <span class="font-serif italic">{{ $event->coupleNames() }}</span>
                    </div>
                </div>

                <p class="text-xs text-ivory/50">&copy; {{ date('Y') }} Wedding Event Management System</p>
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-ink text-champagne">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="font-serif text-lg font-semibold text-ink">Wedding Event</p>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-muted">Management System</p>
                    </div>
                </div>

                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-champagne">Selamat Datang</p>
                <h2 class="mt-2 font-serif text-4xl font-semibold text-ink">Masuk ke Dashboard</h2>
                <p class="mt-2 text-sm text-muted">Gunakan akun admin atau petugas yang telah terdaftar.</p>

                @if (session('error'))
                    <div class="mt-5 rounded-xl border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" data-validate>
                    @csrf
                    <div>
                        <label class="label" for="email">Alamat Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                                <x-icon name="mail" class="h-4 w-4" />
                            </span>
                            <input class="input pl-10" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
                        </div>
                        @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label class="label" for="password">Password</label>
                        </div>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                                <x-icon name="lock" class="h-4 w-4" />
                            </span>
                            <input class="input px-10" type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                            <button type="button" class="absolute inset-y-0 right-2 my-auto flex h-8 w-8 items-center justify-center text-muted transition hover:text-cocoa" data-password-toggle="#password" aria-label="Tampilkan password">
                                <x-icon name="eye" class="h-4 w-4" />
                            </button>
                        </div>
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-cocoa">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full py-3">
                        <x-icon name="log-in" class="h-4 w-4" />
                        Masuk
                    </button>
                </form>

                @if (app()->isLocal())
                    <div class="mt-8 rounded-xl border border-line bg-cream/50 px-4 py-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-cocoa">Akun Demo</p>
                        <div class="mt-2 grid gap-1.5 text-xs text-muted sm:grid-cols-2">
                            <p>Admin: <span class="font-medium text-ink">admin@wedding.test</span></p>
                            <p>Petugas: <span class="font-medium text-ink">petugas@wedding.test</span></p>
                            <p class="sm:col-span-2">Password: <span class="font-medium text-ink">password</span></p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    @stack('scripts')
</body>
</html>
