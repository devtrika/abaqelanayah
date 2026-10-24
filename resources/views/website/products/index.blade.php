@extends('website.layout')

@section('modern', true)

@php
    $heading = $categoryName ?? $brandName ?? $tagName ?? null;
    $query = request('query');
    $banner = $categoryBanner ?? $brandBanner ?? null;
    $sort = request('sort', 'latest');
    $activeAttributes = (array) request('attribute', []);
    $hasFilters = request()->hasAny(['fromPrice', 'toPrice', 'attribute']);
    $sorts = [
        'latest' => trans('website.sort_latest'),
        'price_low_to_high' => trans('website.sort_price_low'),
        'price_high_to_low' => trans('website.sort_price_high'),
        'alphabetic' => trans('website.sort_alphabetic'),
        'toprated' => trans('website.sort_top_rated'),
    ];

    if ($query) {
        $sorts = ['relevance' => trans('website.sort_relevance')] + $sorts;
    }
@endphp

@section('title')
    @if ($query){{ trans('website.search_results_for') }}: "{{ $query }}"@else{{ $heading ?: trans('website.all_products') }}@endif
@endsection

@section('content')
    <div class="sf-container">
        <nav class="sf-breadcrumb" aria-label="breadcrumb">
            <ul>
                <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
                @if ($heading)
                    <li><a href="{{ route('products.index') }}">{{ trans('website.products') }}</a></li>
                    <li>{{ $heading }}</li>
                @else
                    <li>{{ trans('website.products') }}</li>
                @endif
            </ul>
        </nav>

        @if ($banner)
            <div class="sf-listing__banner"><img src="{{ $banner }}" alt="{{ $heading }}"></div>
        @endif

        <div class="sf-listing">
            {{-- Filters: sidebar on desktop, drawer on mobile --}}
            <aside id="sf-drawer-filters" class="sf-listing__filters sf-drawer sf-drawer--start" aria-hidden="true" aria-label="{{ trans('website.filters') }}">
                <div class="sf-drawer__head sf-mobile-flex">
                    <h2 class="sf-drawer__title">{{ trans('website.filters') }}</h2>
                    <button type="button" class="sf-icon-btn" data-sf-close aria-label="{{ trans('website.close') }}"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="GET" action="{{ request()->url() }}" class="sf-drawer__body sf-filters" data-filter-form>
                    @if ($query)
                        <input type="hidden" name="query" value="{{ $query }}">
                    @endif
                    <input type="hidden" name="sort" value="{{ $sort }}">

                    <div class="sf-filter">
                        <h3 class="sf-filter__title">{{ trans('website.categories') }}</h3>
                        <ul class="sf-filter__cats">
                            <li><a href="{{ route('products.index', array_filter(['query' => $query])) }}" class="{{ ! $heading ? 'is-active' : '' }}">{{ trans('website.all_products') }}</a></li>
                            @foreach ($categories->where('is_active', true) as $category)
                                <li>
                                    <a href="{{ $category->url() }}{{ $query ? '?query=' . urlencode($query) : '' }}" class="{{ request()->is('*categories/' . $category->slug . '/*') ? 'is-active' : '' }}">{{ $category->name }}</a>
                                    @if ($category->items->where('is_active', true)->isNotEmpty() && (request()->is('*categories/' . $category->slug . '/*') || $category->items->contains(function ($child) { return request()->is('*categories/' . $child->slug . '/*'); })))
                                        <ul>
                                            @foreach ($category->items->where('is_active', true) as $child)
                                                <li><a href="{{ $child->url() }}" class="{{ request()->is('*categories/' . $child->slug . '/*') ? 'is-active' : '' }}">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="sf-filter">
                        <h3 class="sf-filter__title">{{ trans('website.price') }}</h3>
                        <div class="sf-filter__price">
                            <label>
                                <span>{{ trans('website.price_from') }}</span>
                                <input type="number" name="fromPrice" min="0" step="1" value="{{ request('fromPrice') }}" placeholder="0" inputmode="numeric">
                            </label>
                            <label>
                                <span>{{ trans('website.price_to') }}</span>
                                <input type="number" name="toPrice" min="0" step="1" value="{{ request('toPrice') }}" placeholder="{{ $maxPrice }}" inputmode="numeric">
                            </label>
                        </div>
                    </div>

                    @foreach ($attributes as $attribute)
                        <div class="sf-filter">
                            <h3 class="sf-filter__title">{{ $attribute->name }}</h3>
                            @foreach ($attribute->values as $value)
                                <label class="sf-check">
                                    <input
                                        type="checkbox"
                                        name="attribute[{{ $attribute->slug }}][]"
                                        value="{{ $value->value }}"
                                        @checked(in_array($value->value, (array) ($activeAttributes[$attribute->slug] ?? [])))
                                        data-auto-submit
                                    >
                                    <span>{{ $value->value }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endforeach

                    <div class="sf-filters__actions">
                        <button type="submit" class="sf-btn sf-btn--dark sf-btn--block">{{ trans('website.apply') }}</button>
                        @if ($hasFilters)
                            <a href="{{ request()->url() }}{{ $query ? '?query=' . urlencode($query) : '' }}" class="sf-btn sf-btn--ghost sf-btn--block">{{ trans('website.clear_filters') }}</a>
                        @endif
                    </div>
                </form>
            </aside>

            <section class="sf-listing__main">
                <div class="sf-listing__head">
                    <div>
                        <h1 class="sf-listing__title">
                            @if ($query)
                                {{ trans('website.search_results_for') }} "<span>{{ $query }}</span>"
                            @else
                                {{ $heading ?: trans('website.all_products') }}
                            @endif
                        </h1>
                        <span class="sf-listing__count">{{ trans('website.results_count', ['count' => $products->total()]) }}</span>
                    </div>

                    <div class="sf-listing__tools">
                        <button type="button" class="sf-btn sf-btn--ghost sf-btn--sm sf-mobile-only" data-sf-open="filters">
                            <i class="fa-solid fa-sliders"></i> {{ trans('website.filter') }}
                            @if ($hasFilters)<span class="sf-dot"></span>@endif
                        </button>

                        <label class="sf-select">
                            <span class="sf-sr-only">{{ trans('website.sort_by') }}</span>
                            <i class="fa-solid fa-arrow-down-wide-short"></i>
                            <select data-sort-select aria-label="{{ trans('website.sort_by') }}">
                                @foreach ($sorts as $value => $label)
                                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </div>

                @if ($products->isEmpty())
                    <div class="sf-empty">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <h2>{{ trans('website.no_products') }}</h2>
                        <p>{{ trans('website.no_products_hint') }}</p>
                        <a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.all_products') }}</a>
                    </div>
                @else
                    <div class="sf-grid sf-grid--listing">
                        @foreach ($products as $product)
                            @include('website.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    @include('website.partials.pagination', ['paginator' => $products])
                @endif
            </section>
        </div>
    </div>
@endsection
