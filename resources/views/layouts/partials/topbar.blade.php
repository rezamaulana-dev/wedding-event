@php
    $title = trim($__env->yieldContent('title')) ?: 'Dashboard';
@endphp

<header class="sticky top-0 z-30 border-b border-line/70 bg-ivory/90 backdrop-blur">
    <div class="flex h-[72px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button" class="btn-icon lg:hidden" data-sidebar-toggle aria-label="Buka menu">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-champagne">Admin Panel</p>
                <p class="truncate font-serif text-lg font-semibold leading-tight text-ink">{{ $title }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-secondary btn-sm hidden sm:inline-flex">
                <x-icon name="external-link" class="h-3.5 w-3.5" />
                Lihat Undangan
            </a>

            <div class="relative">
                <button type="button" class="flex items-center gap-2 rounded-full border border-line bg-white py-1.5 pl-1.5 pr-3 text-sm transition hover:border-champagne/60" data-dropdown-toggle>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ink text-[11px] font-semibold text-champagne">
                        {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                    </span>
                    <span class="hidden max-w-[120px] truncate text-[13px] font-medium text-cocoa sm:block">{{ auth()->user()->name }}</span>
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 text-muted" />
                </button>
                <div class="absolute right-0 z-40 mt-2 hidden w-56 rounded-xl border border-line bg-white p-1.5 shadow-xl" data-dropdown-menu>
                    <div class="border-b border-line/70 px-3 py-2">
                        <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                    </div>
                    <button type="button" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-cocoa transition hover:bg-cream/70" data-modal-open="password-modal">
                        <x-icon name="key-round" class="h-4 w-4" />
                        Ubah Password
                    </button>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-cocoa transition hover:bg-cream/70">
                        <x-icon name="external-link" class="h-4 w-4" />
                        Lihat Undangan
                    </a>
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
    </div>
</header>
