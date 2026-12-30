@if ($paginator->hasPages())
    <nav class="flex flex-col items-center justify-between gap-3 border-t border-line pt-4 sm:flex-row" aria-label="Navigasi halaman">
        <p class="text-xs text-ink-muted">
            Menampilkan <span class="font-medium text-ink">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-ink">{{ $paginator->lastItem() }}</span>
            dari <span class="font-medium text-ink">{{ $paginator->total() }}</span> data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 items-center rounded-lg border border-line bg-tile/50 px-3 text-xs text-ink-muted">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex h-8 items-center rounded-lg border border-line bg-tile px-3 text-xs text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-xs text-ink-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="inline-flex h-8 min-w-[32px] items-center justify-center rounded-lg bg-lavender px-2.5 text-xs font-semibold text-canvas">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-8 min-w-[32px] items-center justify-center rounded-lg border border-line bg-tile px-2.5 text-xs text-ink-secondary transition hover:border-lavender/50 hover:text-ink">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex h-8 items-center rounded-lg border border-line bg-tile px-3 text-xs text-ink-secondary transition hover:border-lavender/50 hover:text-ink">Berikutnya</a>
            @else
                <span class="inline-flex h-8 items-center rounded-lg border border-line bg-tile/50 px-3 text-xs text-ink-muted">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
