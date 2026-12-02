@php
    $user = auth()->user();
    $initials = \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
    $links = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
        ['label' => 'Data Tamu', 'route' => 'admin.guests.index', 'active' => 'admin.guests.*', 'icon' => 'users'],
        ['label' => 'Undangan', 'route' => 'admin.invitations.index', 'active' => 'admin.invitations.*', 'icon' => 'mail'],
        ['label' => 'Scan QR', 'route' => 'admin.scan.index', 'active' => 'admin.scan.*', 'icon' => 'scan-line'],
    ];
    $management = [
        ['label' => 'Data Petugas', 'route' => 'admin.officers.index', 'active' => 'admin.officers.*', 'icon' => 'user-cog'],
        ['label' => 'Laporan', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'icon' => 'file-bar-chart'],
        ['label' => 'Pengaturan Event', 'route' => 'admin.event.edit', 'active' => 'admin.event.*', 'icon' => 'settings'],
        ['label' => 'Aktivitas', 'route' => 'admin.activity.index', 'active' => 'admin.activity.*', 'icon' => 'activity'],
    ];
@endphp

<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[272px] -translate-x-full flex-col border-r border-line/80 bg-white/95 backdrop-blur transition-all duration-300 lg:translate-x-0 lg:w-[272px]">
    <div class="flex h-[72px] items-center gap-3 border-b border-line/70 px-5">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-ink text-champagne">
            <x-icon name="heart" class="h-5 w-5" />
        </span>
        <div class="min-w-0" data-sidebar-brand>
            <p class="font-serif text-lg font-semibold leading-tight text-ink">Wedding Event</p>
            <p class="text-[10px] uppercase tracking-[0.22em] text-muted">Management System</p>
        </div>
    </div>

    <nav class="scrollbar-thin flex-1 overflow-y-auto px-3 pb-4">
        <p class="nav-group-label" data-sidebar-label>Menu Utama</p>
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}"
               data-sidebar-link
               class="sidebar-link {{ request()->routeIs($link['active']) ? 'sidebar-link-active' : '' }}">
                <x-icon :name="$link['icon']" class="h-[18px] w-[18px] shrink-0" />
                <span data-sidebar-label>{{ $link['label'] }}</span>
            </a>
        @endforeach

        <p class="nav-group-label" data-sidebar-label>Manajemen</p>
        @foreach ($management as $link)
            <a href="{{ route($link['route']) }}"
               data-sidebar-link
               class="sidebar-link {{ request()->routeIs($link['active']) ? 'sidebar-link-active' : '' }}">
                <x-icon :name="$link['icon']" class="h-[18px] w-[18px] shrink-0" />
                <span data-sidebar-label>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="border-t border-line/70 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-cream/60 p-3" data-sidebar-link>
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-xs font-semibold text-champagne">{{ $initials }}</span>
            <div class="min-w-0" data-sidebar-label>
                <p class="truncate text-[13px] font-semibold text-ink">{{ $user->name }}</p>
                <p class="truncate text-[11px] text-muted">{{ $user->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="sidebar-link w-full text-danger hover:bg-danger-soft hover:text-danger" data-sidebar-link>
                <x-icon name="log-out" class="h-[18px] w-[18px] shrink-0" />
                <span data-sidebar-label>Logout</span>
            </button>
        </form>
        <button type="button" class="sidebar-link mt-1 hidden w-full lg:flex" data-sidebar-collapse data-sidebar-link>
            <x-icon name="panel-left-close" class="h-[18px] w-[18px] shrink-0" data-collapse-icon />
            <span data-sidebar-label>Ciutkan Menu</span>
        </button>
    </div>
</aside>
