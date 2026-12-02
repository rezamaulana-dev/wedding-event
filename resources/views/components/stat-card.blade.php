@props([
    'label',
    'value',
    'icon' => 'users',
    'tone' => 'champagne',
    'hint' => null,
    'trend' => null,
])

@php
    $tones = [
        'champagne' => ['bg' => 'bg-champagne/15', 'text' => 'text-cocoa', 'accent' => 'text-champagne'],
        'success' => ['bg' => 'bg-success-soft', 'text' => 'text-success', 'accent' => 'text-success'],
        'danger' => ['bg' => 'bg-danger-soft', 'text' => 'text-danger', 'accent' => 'text-danger'],
        'warning' => ['bg' => 'bg-warning-soft', 'text' => 'text-warning', 'accent' => 'text-warning'],
        'info' => ['bg' => 'bg-info-soft', 'text' => 'text-info', 'accent' => 'text-info'],
    ];
    $style = $tones[$tone] ?? $tones['champagne'];
@endphp

<div class="card card-body">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">{{ $label }}</p>
            <p class="mt-3 font-serif text-3xl font-semibold leading-none text-ink">{{ $value }}</p>
            @if ($hint)
                <p class="mt-2 text-xs text-muted">{{ $hint }}</p>
            @endif
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $style['bg'] }} {{ $style['text'] }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
    @if ($trend)
        <div class="mt-4 flex items-center gap-1.5 text-xs font-medium {{ $style['accent'] }}">
            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            {{ $trend }}
        </div>
    @endif
</div>
