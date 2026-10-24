{{-- Numbered pagination for a LengthAwarePaginator ($paginator). --}}
@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = collect([1, $last, $current - 1, $current, $current + 1])
            ->filter(function ($page) use ($last) { return $page >= 1 && $page <= $last; })
            ->unique()
            ->sort()
            ->values();
    @endphp

    <nav class="sf-pagination" aria-label="pagination">
        @if ($paginator->onFirstPage())
            <span class="sf-pagination__btn is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'right' : 'left' }}"></i></span>
        @else
            <a class="sf-pagination__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ trans('website.previous') }}"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'right' : 'left' }}"></i></a>
        @endif

        @foreach ($pages as $i => $page)
            @if ($i > 0 && $page - $pages[$i - 1] > 1)
                <span class="sf-pagination__gap">…</span>
            @endif

            @if ($page === $current)
                <span class="sf-pagination__btn is-active" aria-current="page">{{ $page }}</span>
            @else
                <a class="sf-pagination__btn" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="sf-pagination__btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ trans('website.next') }}"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'left' : 'right' }}"></i></a>
        @else
            <span class="sf-pagination__btn is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'left' : 'right' }}"></i></span>
        @endif
    </nav>
@endif
