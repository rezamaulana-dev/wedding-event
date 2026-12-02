@props(['title', 'subtitle' => null, 'eyebrow' => null])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-champagne">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-2xl font-semibold text-ink sm:text-[28px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 max-w-2xl text-sm text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
