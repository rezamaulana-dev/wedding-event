@props(['id', 'title' => null, 'size' => 'md', 'eyebrow' => null])

@php
    $sizes = [
        'sm' => 'sm:max-w-md',
        'md' => 'sm:max-w-lg',
        'lg' => 'sm:max-w-2xl',
        'xl' => 'sm:max-w-4xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div id="{{ $id }}" data-modal class="modal-overlay hidden">
    <div class="modal-panel {{ $sizeClass }} animate-fade-up" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
        @if ($title)
            <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-line/70 bg-white/95 px-5 py-4 backdrop-blur sm:px-6">
                <div>
                    @if ($eyebrow)
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-champagne">{{ $eyebrow }}</p>
                    @endif
                    <h2 id="{{ $id }}-title" class="text-xl font-semibold text-ink">{{ $title }}</h2>
                </div>
                <button type="button" class="btn-icon" data-modal-close aria-label="Tutup">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif

        <div class="px-5 py-5 sm:px-6">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="sticky bottom-0 flex flex-col-reverse gap-2 border-t border-line/70 bg-white/95 px-5 py-4 backdrop-blur sm:flex-row sm:justify-end sm:px-6">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
