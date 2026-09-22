{{-- Paginasi. Butuh: $paginator (LengthAwarePaginator) --}}
@if ($paginator->hasPages())
    <nav class="lpr-pagination" aria-label="{{ __('laporan.paginasi') }}">

        @if ($paginator->onFirstPage())
            <span class="lpr-page lpr-page--disabled" aria-disabled="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="lpr-page" rel="prev" aria-label="{{ __('laporan.halaman_sebelumnya') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
        @endif

        @foreach (range(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $halaman)
            @if ($halaman === $paginator->currentPage())
                <span class="lpr-page lpr-page--active" aria-current="page">{{ $halaman }}</span>
            @else
                <a href="{{ $paginator->url($halaman) }}" class="lpr-page">{{ $halaman }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="lpr-page" rel="next" aria-label="{{ __('laporan.halaman_berikutnya') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        @else
            <span class="lpr-page lpr-page--disabled" aria-disabled="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </span>
        @endif

    </nav>
@endif