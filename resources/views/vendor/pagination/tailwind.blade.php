@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-muted">
            Menampilkan <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-ink">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="btn-icon cursor-not-allowed opacity-40" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn-icon" rel="prev" aria-label="Halaman sebelumnya" data-pagination-link>
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-xs text-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-full bg-ink px-3 text-xs font-semibold text-ivory">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full border border-line bg-white px-3 text-xs font-medium text-cocoa transition hover:border-champagne/60 hover:bg-cream/60" data-pagination-link>{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn-icon" rel="next" aria-label="Halaman berikutnya" data-pagination-link>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="btn-icon cursor-not-allowed opacity-40" aria-disabled="true">
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
