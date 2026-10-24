@extends('website.layout')

@section('modern', true)
@section('title', setting('store_tagline'))

@section('content')
    <div class="sf-container">
        {{-- Hero slider --}}
        @if ($slider && $slider->slides->isNotEmpty())
            <section class="sf-hero" aria-roledescription="carousel">
                <div class="sf-hero__track">
                    @foreach ($slider->slides as $slide)
                        <a href="{{ $slide->call_to_action_url ?: '#' }}" class="sf-hero__slide" @if ($slide->open_in_new_window) target="_blank" rel="noopener" @endif>
                            <img
                                src="{{ $slide->file->path }}"
                                alt="{{ strip_tags($slide->caption_1) }}"
                                width="1600"
                                height="600"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                            >
                        </a>
                    @endforeach
                </div>
                @if ($slider->slides->count() > 1)
                    <div class="sf-hero__dots">
                        @foreach ($slider->slides as $slide)
                            <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="{{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Categories --}}
        @if ($categoryTree->isNotEmpty())
            <section class="sf-section pb-0">
                <div class="sf-section__head">
                    <h2 class="sf-section__title">{{ trans('website.shop_by_category') }}</h2>
                    <a href="{{ route('categories.index') }}" class="sf-section__more" aria-label="{{ trans('website.view_all_categories') }}">{{ trans('website.view_all') }} <i class="fa-solid fa-arrow-{{ is_rtl() ? 'left' : 'right' }}"></i></a>
                </div>
                <div class="sf-cats">
                    @foreach ($categoryTree as $category)
                        <a href="{{ $category->url() }}" class="sf-cat">
                            <span class="sf-cat__img">
                                @if ($category->logo->path)
                                    <img src="{{ $category->logo->path }}" alt="" width="88" height="88" loading="lazy">
                                @endif
                            </span>
                            <span class="sf-cat__name">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Product tabs (section 1) --}}
        @include('website.home.sections.product-tabs', ['tabs' => $tabsOne])

        {{-- Two column banners --}}
        @if (setting('storefront_two_column_banners_enabled') && $twoColumnBanners)
            @php($banners = collect($twoColumnBanners)->filter(function ($banner) { return $banner->image->path; }))
            @if ($banners->isNotEmpty())
                <section class="sf-section">
                    <div class="sf-banners sf-banners--{{ $banners->count() }}">
                        @foreach ($banners as $banner)
                            @include('website.home.sections.banner', ['banner' => $banner])
                        @endforeach
                    </div>
                </section>
            @endif
        @endif

        {{-- Product grid tabs --}}
        @include('website.home.sections.product-tabs', ['tabs' => $gridTabs, 'grid' => true])

        {{-- Three column banners --}}
        @if (setting('storefront_three_column_banners_enabled') && $threeColumnBanners)
            @php($banners = collect($threeColumnBanners)->filter(function ($banner) { return $banner->image->path; }))
            @if ($banners->isNotEmpty())
                <section class="sf-section">
                    <div class="sf-banners sf-banners--3">
                        @foreach ($banners as $banner)
                            @include('website.home.sections.banner', ['banner' => $banner])
                        @endforeach
                    </div>
                </section>
            @endif
        @endif

        {{-- One column banner --}}
        @if (setting('storefront_one_column_banner_enabled') && $oneColumnBanner && $oneColumnBanner->image->path)
            <section class="sf-section">
                @include('website.home.sections.banner', ['banner' => $oneColumnBanner])
            </section>
        @endif

        {{-- Product tabs (section 2) --}}
        @include('website.home.sections.product-tabs', ['tabs' => $tabsTwo, 'title' => setting('storefront_product_tabs_2_section_title')])

        {{-- Store promises --}}
        <section class="sf-section">
            <div class="sf-features">
                <div class="sf-feature"><i class="fa-solid fa-truck-fast"></i><div><strong>{{ trans('website.feature_shipping') }}</strong><span>{{ trans('website.feature_shipping_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-certificate"></i><div><strong>{{ trans('website.feature_original') }}</strong><span>{{ trans('website.feature_original_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-shield-halved"></i><div><strong>{{ trans('website.feature_payment') }}</strong><span>{{ trans('website.feature_payment_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-headset"></i><div><strong>{{ trans('website.feature_support') }}</strong><span>{{ trans('website.feature_support_hint') }}</span></div></div>
            </div>
        </section>
    </div>
@endsection
