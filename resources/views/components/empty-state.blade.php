@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])

<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-cream text-champagne">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>
    <h3 class="mt-4 text-lg font-semibold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-md text-sm text-muted">{{ $description }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
