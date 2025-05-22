@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')
<style>
    .categories-section {
        padding: 30px 15px;
        background-color: #fff;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .section-header h2 {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin: 0;
    }

    .section-header p {
        font-size: 14px;
        color: #888;
        margin: 0;
        flex: 1 1 100%;
    }

    .section-header .view-more {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
    }

    .categories-slider {
        position: relative;
    }
    .swiper-slide {
        text-align: center;
        background: #f9f9f9;
        border-radius: 12px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }

    .swiper-slide a {
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .swiper-slide .category-img-wrapper {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        background-color: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .swiper-slide p {
        margin-top: 10px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        line-height: 1.3;
        max-width: 100px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (max-width: 768px) {
        .swiper-slide .category-img-wrapper {
            width: 80px;
            height: 80px;
        }

        .swiper-slide p {
            font-size: 13px;
            max-width: 80px;
        }
    }



</style>

@includeUnless(is_null($slider), 'public.home.sections.slider')
<div class="categories-section">
    <div class="section-header">
        <h2>{{ trans('storefront::products.browse_categories') }}</h2>
        <p>{{ trans('storefront::products.browse_categories') }}</p>
        <a href="#" class="view-more">View More</a>
    </div>

    <div class="swiper categories-slider">
        <div class="swiper-wrapper">
            <?php
//            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->whereNull('parent_id')->get();
            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->get();
            ?>   
            @foreach ($categoriems as $categorym)
            <div class="swiper-slide">
                <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                    <div class="category-img-wrapper">
                        <img src="{{ $categorym->logo->path }}" alt="{{ $categorym->name }}" />
                    </div>
                    <p>{{ $categorym->name }}</p>
                </a>
            </div>
            <!--                <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                          
                       </a>-->
            @endforeach
        </div>

        أزرار التنقل 
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>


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
