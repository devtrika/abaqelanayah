@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')


@includeUnless(is_null($slider), 'public.home.sections.slider')
<section class="featured-categories-wrap">
    <div class="container">
        <div class="featured-categories-header">
            <div class="swiper categories-slider">
                <div class="swiper-wrapper">
                    <?php
                    $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->get();
                    ?>
                    @foreach ($categoriems as $categorym)
                        <div class="swiper-slide tab-item">
                            <div class="featured-category-image">
                                <img src="{{ $categorym->logo->path }}" alt="{{ $categorym->name }}" />
                            </div>
                            <span class="featured-category-name">
                                <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                                    {{ $categorym->name }}
                                </a>
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </div>
</section>

<!--<div class="categories-section">
    <div class="swiper categories-slider">
        <div class="swiper-wrapper">
            <?php
//            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->whereNull('parent_id')->get();
            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->get();
            ?>   
            @foreach ($categoriems as $categorym)
            <div class="swiper-slide">
                <div class="category-img-wrapper">
                    <img src="{{ $categorym->logo->path }}" alt="{{ $categorym->name }}" />
                </div>
                <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                    <p>{{ $categorym->name }}</p>
                </a>
            </div>

            @endforeach
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>-->

<!--<section class="featured-categories-wrap">
    <div class="container"><div class="featured-categories-header">
            <ul class="tabs featured-categories-tabs">
                <?php
//              $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->whereNull('parent_id')->get();
                $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->get();
                ?>   
                @foreach ($categoriems as $categorym)
                <li class="tab-item active"><div class="featured-category-image">
                        <img src="{{ $categorym->logo->path }}" alt="{{ $categorym->name }}" />
                    </div>
                    <span class="featured-category-name">
                        <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                            {{ $categorym->name }}
                        </a>
                    </span>
                </li>
                @endforeach
            </ul></div> </div> <div></div><div>

    </div><div></div><div></div><div></div><div></div></section>-->


@if (setting('storefront_features_section_enabled'))
<home-features :features="{{ json_encode($features) }}"></home-features>
@endif

@if (setting('storefront_featured_categories_section_enabled'))
<featured-categories :data="{{ json_encode($featuredCategories) }}"></featured-categories>
@endif

@if (setting('storefront_three_column_full_width_banners_enabled'))
<banner-three-column-full-width :data="{{ json_encode($threeColumnFullWidthBanners) }}"></banner-three-column-full-width>
@endif

@if (setting('storefront_product_tabs_1_section_enabled'))
<product-tabs-one :data="{{ json_encode($productTabsOne) }}"></product-tabs-one>
@endif

@if (setting('storefront_top_brands_section_enabled') && $topBrands->isNotEmpty())
<top-brands :top-brands="{{ json_encode($topBrands) }}"></top-brands>
@endif

@if (setting('storefront_flash_sale_and_vertical_products_section_enabled'))
<flash-sale-and-vertical-products :data="{{ json_encode($flashSaleAndVerticalProducts) }}"></flash-sale-and-vertical-products>
@endif

@if (setting('storefront_two_column_banners_enabled'))
<banner-two-column :data="{{ json_encode($twoColumnBanners) }}"></banner-two-column>
@endif

@if (setting('storefront_product_grid_section_enabled'))
<product-grid :data="{{ json_encode($productGrid) }}"></product-grid>
@endif

@if (setting('storefront_three_column_banners_enabled'))
<banner-three-column :data="{{ json_encode($threeColumnBanners) }}"></banner-three-column>
@endif

@if (setting('storefront_product_tabs_2_section_enabled'))
<product-tabs-two :data="{{ json_encode($tabProductsTwo) }}"></product-tabs-two>
@endif

@if (setting('storefront_one_column_banner_enabled'))
<banner-one-column :banner="{{ json_encode($oneColumnBanner) }}"></banner-one-column>
@endif 

<!-- products dlider -->
@if (setting('storefront_product_tabs_1_section_enabled'))
<div class="home-products section pb-5">
    <product-tabs-one :data="{{ json_encode($productTabsOne) }}"></product-tabs-one>
</div>
@endif
<!-- end products dlider -->


@endsection
