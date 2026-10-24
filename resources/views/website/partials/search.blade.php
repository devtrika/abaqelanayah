@php($fieldId = isset($mobile) ? 'sf-search-mobile' : 'sf-search-desktop')

<div class="sf-search">
    <form action="{{ route('products.index') }}" method="GET" role="search">
        <label for="{{ $fieldId }}" class="sf-sr-only">{{ trans('website.search') }}</label>
        <div class="sf-search__field">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                id="{{ $fieldId }}"
                type="search"
                name="query"
                value="{{ request('query') }}"
                placeholder="{{ trans('website.search_placeholder') }}"
                autocomplete="off"
                enterkeyhint="search"
            >
            <button type="submit">{{ trans('website.search') }}</button>
        </div>
    </form>

    <div class="sf-search__panel" hidden>
        <div data-search-idle>
            @if ($mostSearchedKeywords->isNotEmpty())
                <div class="sf-search__label">{{ trans('website.search_most') }}</div>
                <div class="sf-search__chips">
                    @foreach ($mostSearchedKeywords as $keyword)
                        <a class="sf-chip" href="{{ route('products.index', ['query' => $keyword]) }}">{{ $keyword }}</a>
                    @endforeach
                </div>
            @endif
            <div class="sf-search__label">{{ trans('website.categories') }}</div>
            <div class="sf-search__chips">
                @foreach ($categoryTree as $category)
                    <a class="sf-chip" href="{{ $category->url() }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
        <div data-search-results hidden></div>
    </div>
</div>
