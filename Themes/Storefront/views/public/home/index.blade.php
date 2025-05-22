@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')
<style>
  .category-slider {
    scrollbar-width: thin;
    scrollbar-color: #ccc transparent;
  }

  .category-slider::-webkit-scrollbar {
    height: 6px;
  }

  .category-slider::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
  }

  .category-slider img {
    height: 100px;
    object-fit: cover;
  }
</style>

@includeUnless(is_null($slider), 'public.home.sections.slider')
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="fw-bold mb-1">CATEGORIES</h4>
      <small class="text-muted">Get up for new categories</small>
    </div>
    <a href="#" class="text-primary">View More</a>
  </div>

  <div class="category-slider d-flex overflow-auto">
    <div class="card text-center me-3 flex-shrink-0" style="width: 150px;">
      <img src="toys.jpg" class="card-img-top" alt="Toys">
      <div class="card-body p-2">
        <p class="card-text fw-bold mb-0">Toys</p>
      </div>
    </div>
    <div class="card text-center me-3 flex-shrink-0" style="width: 150px;">
      <img src="electronics.jpg" class="card-img-top" alt="Electronics">
      <div class="card-body p-2">
        <p class="card-text fw-bold mb-0">Electronics</p>
      </div>
    </div>
    <div class="card text-center me-3 flex-shrink-0" style="width: 150px;">
      <img src="sports.jpg" class="card-img-top" alt="Sport">
      <div class="card-body p-2">
        <p class="card-text fw-bold mb-0">Sport</p>
      </div>
    </div>
    <div class="card text-center me-3 flex-shrink-0" style="width: 150px;">
      <img src="home.jpg" class="card-img-top" alt="Home">
      <div class="card-body p-2">
        <p class="card-text fw-bold mb-0">Home</p>
      </div>
    </div>
    <div class="card text-center me-3 flex-shrink-0" style="width: 150px;">
      <img src="pets.jpg" class="card-img-top" alt="Pets">
      <div class="card-body p-2">
        <p class="card-text fw-bold mb-0">Pets</p>
      </div>
    </div>
    <!-- ضيف كروت تانية حسب الأقسام -->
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
