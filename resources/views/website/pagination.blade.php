{{-- Default paginator view (Paginator::defaultView): numbered for length-aware paginators, prev/next otherwise. --}}
@if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
    @include('website.partials.pagination', ['paginator' => $paginator])
@elseif ($paginator->hasPages())
    <nav class="sf-pagination pagination" aria-label="pagination">
        @if ($paginator->onFirstPage())
            <span class="sf-pagination__btn is-disabled page-link">&lsaquo;</span>
        @else
            <a class="sf-pagination__btn page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo;</a>
        @endif
        @if ($paginator->hasMorePages())
            <a class="sf-pagination__btn page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">&rsaquo;</a>
        @else
            <span class="sf-pagination__btn is-disabled page-link">&rsaquo;</span>
        @endif
    </nav>
@endif
