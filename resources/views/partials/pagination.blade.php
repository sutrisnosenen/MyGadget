@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman produk">
        @if ($paginator->onFirstPage())
            <span class="pagination__link is-disabled">Sebelumnya</span>
        @else
            <a class="pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page == $paginator->currentPage())
                <span class="pagination__link is-current" aria-current="page">{{ $page }}</span>
            @else
                <a class="pagination__link" href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="pagination__link is-disabled">Berikutnya</span>
        @endif
    </nav>
@endif
