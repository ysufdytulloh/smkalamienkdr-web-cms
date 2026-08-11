@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-4 border-t border-line pt-6">

        @if ($paginator->onFirstPage())
            <span class="rounded-pill border border-line bg-white px-4 py-2 text-[13.5px] text-muted opacity-50">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="rounded-pill border border-line bg-white px-4 py-2 text-[13.5px] text-ink transition-colors hover:border-hijau-500 hover:text-hijau-500">
                &larr; Sebelumnya
            </a>
        @endif

        <p class="text-[13px] text-muted">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="rounded-pill border border-line bg-white px-4 py-2 text-[13.5px] text-ink transition-colors hover:border-hijau-500 hover:text-hijau-500">
                Berikutnya &rarr;
            </a>
        @else
            <span class="rounded-pill border border-line bg-white px-4 py-2 text-[13.5px] text-muted opacity-50">Berikutnya &rarr;</span>
        @endif
    </nav>
@endif
