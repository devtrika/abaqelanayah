@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')
    <!-- @includeUnless(is_null($slider), 'public.home.sections.slider')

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
    @endif -->

    <!-- home-main-section -->
    <section class="home-main-section pt-5">
        <div class="container home-container">
 @php
                    $lang = Config::get('app.locale');
                @endphp
            @if($brand)
               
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
            @endif
            {{-- <h2 class="heading-lg text-center mb-5 {{ !$brand ? 'pt-5' : '' }}">
            {{ trans('storefront::index.welcomemsg') }}
            </h2> --}}
            <div class="row">
                <div class="col-md-9">
                    <div class="intro-text py-4">
                        <h5 class="text-content mb-4">
                        {!! trans('storefront::index.welcomebody') !!}
                        </h5>
                        <a href="/bundles" class="gray-link h6">
                            {{ trans('storefront::index.showbundles') }}
                            <small><i class="las la-angle-right rotate-180"></i></small>
                        </a>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="intro-image mb-4">
                        @if(is_rtl())
                        <img src="/custom-theme/images/home-intro-rtl.png" alt="banner image" class="mw-100">
                        @else
                        <img src="/custom-theme/images/home-intro.png" alt="banner image" class="mw-100">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end home-main-section -->

    <!-- features-section -->
    <section class="features-section py-4 text-center">
        <div class="container">
            <h2 class="heading-md mb-3 mb-md-4 mt-sm-3">
                {{ trans('storefront::index.bundlesadvantages') }}
            </h2>

            <div class="row justify-content-center">
                {{-- <div class="col-9 col-md-6 col-xl-4 m-b-30 feature-container"> --}}
                    {{-- <div class="feature px-2 py-3 h-100">
                        <div class="feature-image mt-2 mx-auto d-flex align-items-center">
                            <img src="/custom-theme/images/features/student.svg" alt="feature image"
                                class="mw-100 mh-100">
                        </div>
                        <h5 class="feature-title my-3">{{ trans('storefront::index.studentsoffers') }}</h5>
                        <p class="faeture-desc m-0">{{ trans('storefront::index.getstudentsoffers') }}</p>
                        <h5 class="feature-title"><a href="{{ Auth::check()?'/bundles':route('register') }}" class="d-block mt-3">{{ trans('storefront::index.clickhere') }}</a></h5>

                    </div> --}}
                {{-- </div> --}}

                <div class="col-9 col-md-6 col-xl-6 mb-2 feature-container">
                    <div class="feature px-2 py-3 h-100">
                        <div class="feature-image mt-2 mx-auto d-flex align-items-center">
                            <img src="/custom-theme/images/features/shipped.svg" alt="feature image"
                                class="mw-100 mh-100">
                        </div>
                        <h5 class="feature-title my-3">{{ trans('storefront::index.homedelivery') }}</h5>
                        <p class="faeture-desc m-0"> {{ trans('storefront::index.buyandhomedelivery') }}</p>
                    </div>
                </div>

                <div class="col-9 col-md-6 col-xl-6 mb-2 feature-container">
                    <div class="feature px-2 py-3 h-100">
                        <div class="feature-image mt-2 mx-auto d-flex align-items-center">
                            <img src="/custom-theme/images/features/warranty.svg" alt="feature image"
                                class="mw-100 mh-100">
                        </div>
                        <h5 class="feature-title my-3">{{ trans('storefront::index.producrwarrantly') }}</h5>
                        <p class="faeture-desc m-0"> {{ trans('storefront::index.producrwarrantlypage') }}</p>
                    </div>
                </div>

                {{-- <div class="col-9 col-md-6 col-xl-6 m-b-30 feature-container"> --}}
                    {{-- <div class="feature px-2 py-3 h-100">
                        <div class="feature-image mt-2 mx-auto d-flex align-items-center">
                            <img src="/custom-theme/images/features/tablet.svg" alt="feature image"
                                class="mw-100 mh-100">
                        </div>
                        <h5 class="feature-title my-3">{{ trans('storefront::index.availableforall') }}</h5>
                        <p class="faeture-desc m-0">{{ trans('storefront::index.availableforallstaff') }}</p>
                    </div> --}}
                {{-- </div> --}}
            </div>
        </div>
    </section>
    <!-- end features-section -->

    {{-- apps-section --}}
    <div class="container">
        <section class="apps-section col-xl-16 mx-auto pt-4 pb-1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-3 mb-sm-4">
                        <div class="apps-images d-flex justify-content-center align-items-end flwx-wrap">
                            <div class="app-image mx-2">
                                <img src="/custom-theme/images/apps/Microsoft-Teams.png" alt="app image" class="mw-100">
                            </div>
        
                            <div class="app-image mx-2">
                                <img src="/custom-theme/images/apps/Microsoft-Office.png" alt="app image" class="mw-100">
                            </div>

                            <div class="app-image mx-2">
                                <img src="/custom-theme/images/apps/zoom.png" alt="app image" class="mw-100">
                            </div>

                            <div class="app-image mx-2">
                                <img src="/custom-theme/images/apps/google-meet.png" alt="app image" class="mw-100">
                            </div>

                            <div class="app-image mx-2">
                                <img src="/custom-theme/images/apps/google-classroom.png" alt="app image" class="mw-100">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-10 mb-3 mb-sm-4">
                        <div class="text-content">
                            <h3 class="heading font-weight-bold text-center text-lg-left">
                                {{ trans('storefront::index.enjohoffersbundles') }}
                                
                            </h3>
                        </div>
                    </div>
                </div>                
            </div>
        </section>
    </div>
    {{-- end apps-section --}}


    {{-- dex-banner --}}
    <div class="container pt-4">
        <section class="apps-section col-xl-16 mx-auto p-0">
            <div class="container">
                <div class="row align-items-center justify-content-center">                    
                    <div class="col-md-14 col-lg-11 mb-3 mb-sm-4 mb-lg-0 order-2 order-lg-1">
                        <div class="text-content">
                            <h3 class="heading font-weight-bold text-center">

 {{ trans('storefront::index.withoutequipments') }}                            </h3>
                        </div>
                    </div>

                    <div class="col-md-8 col-lg-7 mb-3 mb-sm-4 mb-lg-0 p-0 order-1 order-lg-2">
                        <div class="text-center">
                            <picture class="dex-image">
                                <source media="(max-width:991px)" srcset="/custom-theme/images/dex-sm.svg">
                                <img src="/custom-theme/images/dex-lg.svg" alt="dex image" class="mw-100">
                            </picture>
                        </div>
                    </div>
                </div>                
            </div>
        </section>
    </div>
    {{-- end dex-banner --}}


    @if(count($bundles))
        <!-- bundle section --><?php $ii =0 ?>
        @foreach($bundles as $bundle)
            <section class="bundle-section">
                <div class="container">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-image-container">
                            <!-- bundle-image -->
                            <div class="bundle-image text-center">
                                <img src="{{$bundle->base_image ?  $bundle->base_image->path :''  }}"
                                    alt="{{$bundle->name}}" class="mw-100">
                            </div>
                            <!-- endbundle-image -->
                        </div>

                        <!-- bundle-desc -->
                        <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-desc-container">
                            <div class="bundle-desc">
                                <h2 class="bundle-name heading-md mb-3"><a href="/products/{{$bundle->slug}}" class="text-dark">{{$bundle->name}}</a></h2>
                                <ul class="features-list pl-3">
                                    @if($bundle->short_description)
                                        <li class="feature-item font-weight-normal">{{$bundle->short_description}}
                                        </li>
                                    @endif
                                
                                </ul>
                                <?php $partnershipcode = Cookie::get('partnershipcode'); ?>
                                <div class="bundle-price d-flex flex-wrap h6 mt-4">
                                    @if (auth()->check() || $partnershipcode)
                                        {!! $bundle->formatted_price !!}
                                    @endif
                                </div>

                                <div class="bundle-actions mt-3">
                                    <button class="btn btn-primary rounded-pill mr-3 buy-bundle-btn" data-id="{{$bundle->id}}"> 
                                        {{ trans('storefront::index.buynow') }}
                                    </button>
                                    <a href="/products/{{$bundle->slug}}" class="gray-link h6 m-0 know-more-link">
                                        {{ trans('storefront::index.knowmore') }}
                                        <small><i class="las la-angle-right rotate-180"></i></small>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- end bundle-desc -->
                    </div>
                </div>
            </section> @if($ii == 1)<section class="partners-section text-center py-5 mt-3">
        <h2 class="heading-md mb-5">@if($lang == 'en')You can get your premium packages and discounts up to 25% @else  يمكنك الحصول على باقاتك المميزة وخصومات تصل إلى 25٪
@endif</h2>
        <div class="partners-slider col-11 mx-auto p-0">
            @php
            $lang = Config::get('app.locale');
        @endphp
        <?php $brands = \Modules\Brand\Entities\Brand::with('files')->get(); ?>
        @foreach ($brands as $brand)
            <div class="slider-card mb-5"  >
                <a href="/bundles/{{$brand['slug']}}" class="partner-image d-flex align-items-center justify-content-center px-3">
                    <img src="{{ $brand->logo->path }}" alt="{{$brand->translate($lang)->name ?? ''}}" class="mw-100">
                </a>
            </div>
            @endforeach
        </div>
    </section>@endif<?php $ii++ ?>
        @endforeach
        <!-- end bundle section -->
    @endif
    @if(count($bundles)<2)
    <section class="partners-section text-center py-5 mt-3">
        <h2 class="heading-md mb-5">@if($lang == 'en')You can get your premium packages and discounts up to 25% @else  يمكنك الحصول على باقاتك المميزة وخصومات تصل إلى 25٪
@endif</h2>
        <div class="partners-slider col-11 mx-auto p-0">
            @php
            $lang = Config::get('app.locale');
        @endphp
        <?php $brands = \Modules\Brand\Entities\Brand::with('files')->get(); ?>
        @foreach ($brands as $brand)
            <div class="slider-card mb-5"  >
                <a href="/bundles/{{$brand['slug']}}" class="partner-image d-flex align-items-center justify-content-center px-3">
                    <img src="{{ $brand->logo->path }}" alt="{{$brand->translate($lang)->name ?? ''}}" class="mw-100">
                </a>
            </div>
            @endforeach
        </div>
    </section>
@endif
    <!-- products dlider -->
    @if (setting('storefront_product_tabs_1_section_enabled'))
        <div class="home-products section pb-5">
            <product-tabs-one :data="{{ json_encode($productTabsOne) }}"></product-tabs-one>
        </div>
    @endif
    <!-- end products dlider -->

    <!-- offer-section -->
    <section class="offer-section">
        <div class="container p-xl-0">
            <div class="row align-items-center">
                <div class="col-md-9 m-b-30 p-0">
                    <div class="offer-image">
                        <img src="/custom-theme/images/offer.png" alt="offer image" class="mw-100">
                    </div>
                </div>

                <div class="col-md-9 m-b-30">
                    <div class="offer-content text-center text-md-left">
                        <h3 class="offer-heading">{{ trans('storefront::index.specialoffersforyou') }}
                            
                            </h3>
                        <h5 class="text-muted mt-3 mb-4">{{ trans('storefront::index.addyoursource') }}</h5>
                        <a href="/partner-registration" class="btn btn-outline-black rounded-pill subscribe-btn">
                        {{ trans('storefront::index.joinourpartners') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end offer-section -->
@endsection
