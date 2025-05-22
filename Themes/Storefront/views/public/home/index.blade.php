@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')
<style>
   .product__slider {
  position: relative;
  width: 100%;
  padding-block: 2.5rem;
}

.container {
  position: relative;
  width: max(350px, calc(100% - 30px));
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

/* section header */
.section__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
}

.section__header h3 {
  text-transform: uppercase;
  font-size: calc(1.2rem + 0.4vw);
  color: #000;
  opacity: 0.8;
}

.slider__controls {
  display: flex;
  justify-content: start;
  gap: 10px;
}

.slider__controls .btn {
  padding: 5px 12px;
  background-color: #fff;
  border: 2px solid #000;
  border-radius: 3px;
  opacity: 0.8;
  cursor: pointer;
}

.slider__controls .btn i {
  font-size: 1.5rem;
}

/* slider style */
.slider__wrapper,
.slider {
  position: relative;
  width: 100%;
}

.slider__item {
  position: relative;
  width: auto;
  height: 350px;
}

.item__content {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: start;
  align-items: center;
  gap: 5px;
  background-color: #ffffff;
  border-radius: 5px;
  overflow: hidden;
}

.img__box {
  position: relative;
  width: 100%;
  height: 100%;
}

.img__box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.slider__body {
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding-inline: 10px;
}

.slider__body h3 {
  font-size: calc(1rem + 0.5vw);
  font-weight: 700;
  text-transform: capitalize;
  color: #000;
  opacity: 0.8;
}

.slider__body a {
  border: 2px solid #000;
  padding: 8px 15px;
  text-transform: capitalize;
  font-size: 1rem;
  width: max-content;
  text-decoration: none;
  user-select: none;
  border-radius: 2px;
  margin-block-start: 20px;
  color: #000;
  opacity: 0.8;
  font-weight: 500;
}

.tns-nav {
  text-align: center;
  margin-block-start: 20px;
}

.tns-nav button {
  background-color: #b8b6b6;
  border: none;
  padding: 5px;
  margin-right: 10px;
  border-radius: 50%;
}

.tns-nav .tns-nav-active {
  background-color: #000;
}

button [data-action="stop"] {
  display: none;
}

@media (min-width: 640px) {
  .container {
    width: 90%;
  }
}
@media (min-width: 1024px) {
  .container {
    width: 80%;
  }
}
@media (min-width: 1280px) {
  .container {
    width: 75%;
  }
}


</style>

@includeUnless(is_null($slider), 'public.home.sections.slider')
<section id="product-slider" class="product__slider">
  <div class="container">
    <!-- section header -->
    <div class="section__header">
      <h3>organic product slider</h3>
      <!-- controlers -->
      <div id="slider-controls" class="slider__controls">
        <button class="previous btn">
          <i class="ri-arrow-left-s-line"></i>
        </button>
        <button class="next btn"><i class="ri-arrow-right-s-line"></i></button>
      </div>
    </div>
    <!-- products slider -->
    <div class="slider__wrapper">
      <div class="slider">
        <!-- dynamic data -->
      </div>
    </div>
  </div>
</section>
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
                <!--<a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">-->
                    <img src="{{ $categorym->logo->path }}" alt="{{ $categorym->name }}" />
                    <p>  {{ $categorym->name }}</p>
                <!--</a>-->
            </div>
            @endforeach
        </div>

        <!-- أزرار التنقل -->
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
