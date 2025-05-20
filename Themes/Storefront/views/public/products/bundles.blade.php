@extends('public.layout')

@section('title')
@if (request()->has('query'))
{{ trans('storefront::products.search_results_for') }}: "{{ request('query') }}"
@else
{{ trans('storefront::products.shop') }}
@endif
@endsection

@push('globals')
<script>
    FleetCart.langs['storefront::products.showing_results'] = '{{ trans("storefront::products.showing_results") }}';
    FleetCart.langs['storefront::products.show_more'] = '{{ trans("storefront::products.show_more") }}';
    FleetCart.langs['storefront::products.show_less'] = '{{ trans("storefront::products.show_less") }}';
</script>
@endpush

@section('content')
<bundles-index
    initial-query="{{ request('query') }}"
    initial-brand-name="{{ $brandName ?? '' }}"
    initial-brand-banner="{{ $brandBanner ?? '' }}"
    initial-brand-slug="{{ request('brand') }}"
    initial-category-name="{{ $categoryName ?? '' }}"
    initial-category-banner="{{ $categoryBanner ?? '' }}"
    initial-category-slug="{{ request('category') }}"
    initial-tag-name="{{ $tagName ?? '' }}"
    initial-tag-slug="{{ request('tag') }}"
    :initial-attribute="{{ json_encode(request('attribute', [])) }}"
    :max-price="{{ $maxPrices }}"
    initial-sort="{{ request('sort', 'latest') }}"
    :initial-per-page="{{ request('perPage', 30) }}"
    :initial-page="{{ request('page', 1) }}"
    initial-view-mode="{{ request('viewMode', 'grid') }}"
    inline-template
    >
    {{-- if partner exist => add class mt-3 to product-search-wrap else remove it --}}
    <?php
    $brand_id = Cookie::get('brand_id');
    $userBrand = null;
    if (Auth::check())
        $userBrand = \Modules\Brand\Entities\BrandUser::where('user_id', Auth::user()->id)->where('status', '1')->first();
    $brand = [];
    if (isset($brands_id))
        $brand = \Modules\Brand\Entities\Brand::with('files')->where('id', $brands_id)->first();
    elseif ($userBrand) {
        $brand = \Modules\Brand\Entities\Brand::with('files')->where('id', $userBrand['brand_id'])->first();
    } elseif ($brand_id)
        $brand = \Modules\Brand\Entities\Brand::with('files')->where('id', $brand_id)->first();
    ?>
    <section class="product-search-wrap mb-5 mt-3">
        @if($brand)
        @php
        $lang = Config::get('app.locale');
        @endphp
        <!--                <div class="d-flex align-items-center partner-container">
        
                            @if ($brand->logo->exists)
                                <div class="partner-image mr-2">
                                    <img src="{{ $brand->logo->path }}" alt="partner image" class="mw-100">
                                </div>
                            @else
                                <div class="partner-image mr-2">
                                    <img src="{{ asset('themes/storefront/public/images/image-placeholder.png') }}"
                                         alt="partner image" class="mw-100">
                                </div>
        
                            @endif
                            <div class="partner-info">
                                <h5 class="partner-name">{{$brand->translate($lang)->name ?? ''}}</h5>
                                <span class="partner-location text-muted">الكويت</span>
                            </div>
                        </div>-->


        {{-- partner-container --}}
        <div class="d-flex align-items-center container partner-container mb-3">
            <div class="partner-image mr-2">
                @if ($brand->logo->exists)
                <img src="{{ $brand->logo->path }}"
                     alt="{{$brand->translate($lang)->name ?? ''}}" class="mw-100">
                @else

                <img src="{{ asset('themes/storefront/public/images/image-placeholder.png') }}"
                     alt="{{$brand->translate($lang)->name ?? ''}}" class="mw-100">

                @endif
            </div>

            <div class="partner-info">
                <h5 class="partner-name">{{$brand->translate($lang)->name ?? ''}}</h5>
                <span class="partner-location text-muted">{{$lang == 'ar' ?'الكويت':'Kuwait'}}</span>
            </div>
        </div>
        @endif
        {{-- end partner-container --}}

        <div class="container">
            <div class="product-search">
                <div class="product-search-left">
<!--                    @if ($categories->isNotEmpty())
                    <div class="d-none d-lg-block browse-categories-wrap">
                        <h4 class="section-title">
                            {{ trans('storefront::products.browse_categories') }}
                        </h4>

                        @include('public.products.index.browse_categories')
                    </div>
                    @endif-->

                    @include('public.products.index.filter')
                    <!-- @include('public.products.index.latest_products') -->
                </div>

                <div class="product-search-right" v-cloak>
                    <div class="d-none d-lg-block categories-banner" v-if="brandBanner">
                        <img :src="brandBanner" alt="Brand banner">
                    </div>

                    <div class="d-none d-lg-block categories-banner" v-else-if="categoryBanner">
                        <img :src="categoryBanner" alt="Category banner">
                    </div>

                    <div class="search-result">
                        <div class="search-box d-flex align-items-center justify-content-between mb-3">
                            <h2 class="mr-5 mb-1"> {{ trans('storefront::index.bundles') }}</h2>
                            <header-search
                                :categories="{{ $categories }}"
                                initial-query="{{ request('query') }}"
                                initial-category="{{ request('category') }}"
                                :hideSmallSearchIcon="false"
                                >
                            </header-search>
                        </div>
                        <div class="search-result-top">
                            <div class="content-left">
                                <h4 v-if="queryParams.query">
                                    {{ trans('storefront::products.search_results_for') }} <span>"@{{ queryParams.query }}"</span>
                                </h4>
                                <h4 v-else-if="queryParams.brand" v-text="initialBrandName"></h4>
                                <h4 v-else-if="queryParams.category" v-text="categoryName"></h4>
                                <h4 v-else-if="queryParams.tag" v-text="initialTagName"></h4>
                                <h4 v-else>{{ trans('storefront::products.shop') }}</h4>
                            </div>

                            <div class="content-right">
                                <div class="mobile-view-filter">
                                    <i class="las la-sliders-h"></i>
                                    {{ trans('storefront::products.filters') }}
                                </div>

                                <div class="sorting-bar">
                                    <!-- <div class="view-type">
                                        <button
                                            type="submit"
                                            class="btn btn-grid-view"
                                            :class="{ active: viewMode === 'grid' }"
                                            title="{{ trans('storefront::products.grid_view') }}"
                                            @click="viewMode = 'grid'"
                                        >
                                            <i class="las la-th-large"></i>
                                        </button>

                                        <button
                                            type="submit"
                                            class="btn btn-list-view"
                                            :class="{ active: viewMode === 'list' }"
                                            title="{{ trans('storefront::products.list_view') }}"
                                            @click="viewMode = 'list'"
                                        >
                                            <i class="las la-list"></i>
                                        </button>
                                    </div> -->

                                    <div class="form-group m-r-20">
                                        <select
                                            class="form-control custom-select-option right arrow-black"
                                            v-model="queryParams.sort"
                                            ref="sortSelect"
                                            >
                                            @foreach (trans('storefront::products.sort_options') as $key => $value)
                                            <option
                                                value="{{ $key }}"
                                                {{ request('sort', 'latest') === $key ? 'selected' : '' }}
                                                >
                                                {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <select
                                        class="form-control custom-select-option right arrow-black"
                                        v-model="queryParams.perPage"
                                        ref="perPageSelect"
                                        >
                                        @foreach (trans('storefront::products.per_page_options') as $key => $value)
                                        <option
                                            value="{{ $key }}"
                                            {{ request('perPage', 30) == $key ? 'selected' : '' }}
                                            >
                                            {{ $value }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="search-result-middle" :class="{ empty: emptyProducts, loading: fetchingProducts }">
                     <div class="grid-view-products" v-if="viewMode === 'grid'">
                        <product-card-grid-view v-for="product in products.data" :key="product.id" :is_bundle="true" :product="product"></product-card-grid-view>
                    </div>

                    <div class="list-view-products" v-if="viewMode === 'list'">
                        <product-card-list-view v-for="product in products.data" :key="product.id" :product="product"></product-card-list-view>
                    </div>

                    <div class="empty-message" v-if="! fetchingProducts && emptyProducts">
                        @include('public.products.index.empty_results_logo')

                        <h2>{{ trans('storefront::products.no_product_found') }}</h2>
                    </div>
                </div>

                <div class="search-result-bottom" v-if="! emptyProducts">
                    <span class="showing-results" v-text="showingResults"></span>

                    <v-pagination
                        :total-page="totalPage"
                        :current-page="queryParams.page"
                        @page-changed="changePage"
                        v-if="products.total > queryParams.perPage"
                        >
                    </v-pagination>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
</bundles-index>
@endsection
