<!DOCTYPE html>
<html lang="{{ locale() }}">
    <head>
        <base href="{{ config('app.url') }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

        <title>
            @hasSection('title')
                @yield('title') - {{ setting('store_name') }}
            @else
                {{ setting('store_name') }}
            @endif
        </title>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KL5LWDM');</script>
<!-- End Google Tag Manager -->
        @stack('meta')

        <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500&display=swap" rel="stylesheet">

        @if (is_rtl())
            <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.rtl.css')) }}">
        @else
            <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.css')) }}">
        @endif

        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">

        <!-- custom style -->
        <link rel="stylesheet" href="/custom-theme/css/main.css">
        @stack('styles')

        {!! setting('custom_header_assets') !!}
        <script>
            window.FleetCart = {
                baseUrl: '{{ config("app.url") }}',
                rtl: {{ is_rtl() ? 'true' : 'false' }},
                storeName: '{{ setting("store_name") }}',
                storeLogo: '{{ $logo }}',
                loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                isAuthUser: {{ auth()->check()  ? 'true' : 'false' }},
                csrfToken: '{{ csrf_token() }}',
                stripePublishableKey: '{{ setting("stripe_publishable_key") }}',
                razorpayKeyId: '{{ setting("razorpay_key_id") }}',
                cart: {!! $cart !!},
                wishlist: {!! $wishlist !!},
                compareList: {!! $compareList !!},
                langs: {
                    'storefront::layout.next': '{{ trans("storefront::layout.next") }}',
                    'storefront::layout.prev': '{{ trans("storefront::layout.prev") }}',
                    'storefront::layout.search_for_products': '{{ trans("storefront::layout.search_for_products") }}',
                    'storefront::layout.all_categories': '{{ trans("storefront::layout.all_categories") }}',
                    'storefront::layout.most_searched': '{{ trans("storefront::layout.most_searched") }}',
                    'storefront::layout.search_for_products': '{{ trans("storefront::layout.search_for_products") }}',
                    'storefront::layout.category_suggestions': '{{ trans("storefront::layout.category_suggestions") }}',
                    'storefront::layout.product_suggestions': '{{ trans("storefront::layout.product_suggestions") }}',
                    'storefront::layout.product_suggestions': '{{ trans("storefront::layout.product_suggestions") }}',
                    'storefront::layout.more_results': '{{ trans("storefront::layout.more_results") }}',
                    'storefront::product_card.out_of_stock': '{{ trans("storefront::product_card.out_of_stock") }}',
                    'storefront::product_card.has_offer': '{{ trans("storefront::product_card.has_offer") }}',
                    'storefront::product_card.new': '{{ trans("storefront::product_card.new") }}',
                    'storefront::product_card.add_to_cart': '{{ trans("storefront::product_card.add_to_cart") }}',
                    'storefront::product_card.view_options': '{{ trans("storefront::product_card.view_options") }}',
                    'storefront::product_card.compare': '{{ trans("storefront::product_card.compare") }}',
                    'storefront::product_card.wishlist': '{{ trans("storefront::product_card.wishlist") }}',
                    'storefront::product_card.available': '{{ trans("storefront::product_card.available") }}',
                    'storefront::product_card.sold': '{{ trans("storefront::product_card.sold") }}',
                    'storefront::product_card.years': '{{ trans("storefront::product_card.years") }}',
                    'storefront::product_card.months': '{{ trans("storefront::product_card.months") }}',
                    'storefront::product_card.weeks': '{{ trans("storefront::product_card.weeks") }}',
                    'storefront::product_card.days': '{{ trans("storefront::product_card.days") }}',
                    'storefront::product_card.hours': '{{ trans("storefront::product_card.hours") }}',
                    'storefront::product_card.minutes': '{{ trans("storefront::product_card.minutes") }}',
                    'storefront::product_card.seconds': '{{ trans("storefront::product_card.seconds") }}',
                },
            };
        </script>

        {!! $schemaMarkup->toScript() !!}

        @stack('globals')

        @routes

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

    </head>

    <body
        class="page-template {{ is_rtl() ? 'rtl' : 'ltr' }}"
        data-theme-color="#{{ $themeColor->getHex() }}"
        style="--color-primary: #{{ $themeColor->getHex() }};
            --color-primary-hover: #{{ $themeColor->darken(8) }};
            --color-primary-transparent: {{ color2rgba($themeColor, 0.8) }};
            --color-primary-transparent-lite: {{ color2rgba($themeColor, 0.3) }};"
    >


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KL5LWDM"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        {{-- <div class="alert top-alert alert-dismissible fade show position-static m-0 px-3 py-2 text-light text-center border-0 rounded-0" role="alert">
            <a href="#" class="text-light col">COVID-19 UPDATES <small><i class="las la-angle-right rotate-180"></i></small></a>
            <a type="button" class="ml-auto" data-dismiss="alert">
                <i class="las la-times-circle h4 m-0"></i>
            </a>
        </div> --}}

        <div class="wrapper d-flex flex-column justify-content-between" id="app">
             <!--@include('public.layout.top_nav')--> 
            @include('public.layout.header')
             <!--@include('public.layout.navigation')--> 
            @include('public.layout.breadcrumb')

            @yield('content')

            @include('public.home.sections.subscribe')
            @include('public.layout.footer')

            <div class="overlay"></div>

            @include('public.layout.sidebar_menu')
            @include('public.layout.sidebar_cart')
            @include('public.layout.alert')
            @include('public.layout.newsletter_popup')
            @include('public.layout.cookie_bar')
        </div>

        @include('public.layout.signin_popups')

        <!-- Modal -->
        <div class="modal fade" id="payment-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body px-2">
                    <iframe src="/nbk" title="Payment Iframe" id="payment-iframe" style="border:none;overflow:hidden;width:100%;min-height:370px;"></iframe>
                </div>
            </div>
            </div>
        </div>

        @stack('pre-scripts')

        <!-- <script src="{{ v(Theme::url('public/js/app.js')) }}"></script> -->

        <!-- custom js -->
        <script src="/custom-theme/js/main.js"></script>

        @stack('scripts')

        {!! setting('custom_footer_assets') !!}
    </body>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.categories-slider', {
            slidesPerView: 2.3,
            spaceBetween: 12,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                480: {
                    slidesPerView: 3.5,
                    spaceBetween: 15,
                },
                768: {
                    slidesPerView: 5,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 6,
                    spaceBetween: 25,
                },
            },
        });
    });
</script>
<style>
   .categories-section {
    padding: 20px;
}
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.section-header h2 {
    font-size: 24px;
    font-weight: bold;
}
.section-header p {
    font-size: 14px;
    color: #777;
}
.section-header .view-more {
    color: #007bff;
    text-decoration: none;
    font-size: 14px;
}

/* Slider styles */
.categories-slider {
    margin-top: 20px;
}

.swiper-slide {
    text-align: center;
    background: #fff;
    border-radius: 12px;
    padding: 12px 10px;
    box-shadow: 0 0 4px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Wrap the image in a container with fixed size */
.swiper-slide img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
    background-color: #eee;
    display: block;
}

/* Category name text */
.swiper-slide p {
    margin-top: 10px;
    font-size: 14px;
    /*font-weight: 600;*/
    text-align: center;
    line-height: 1.3;
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Responsive for smaller screens */
@media (max-width: 768px) {
    .swiper-slide img {
        width: 80px;
        height: 80px;
    }

    .swiper-slide p {
        font-size: 13px;
        max-width: 80px;
    }
}
/* تصغير حجم أزرار التنقل */
.swiper-button-next,
.swiper-button-prev {
    width: 30px;
    height: 30px;
    background-color: rgba(0, 123, 255, 0.1); /* خلفية خفيفة */
    border-radius: 50%;
    color: #007bff; /* لون السهم */
    font-size: 16px;
}

/* تضبيط السهم نفسه */
.swiper-button-next::after,
.swiper-button-prev::after {
    font-size: 16px; /* حجم الأيقونة */
}

/* تعديل مكان الأزرار شوية لو حابب */
.swiper-button-prev {
    left: -10px;
}

.swiper-button-next {
    right: -10px;
}

/* موبايل */
@media (max-width: 768px) {
    .swiper-button-next,
    .swiper-button-prev {
        width: 25px;
        height: 25px;
    }

    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 13px;
    }
}
.featured-categories-wrap {
    padding: 20px 0;
    background-color: #f8f8f8;
}

.featured-categories-header {
    position: relative;
}

.categories-slider {
    position: relative;
    padding: 10px 0;
}

.swiper-slide.tab-item {
    background-color: #fff;
    border-radius: 12px;
    text-align: center;
    padding: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    height: auto;
}

.featured-category-image {
    width: 100%;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.featured-category-image img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}

.featured-category-name {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    font-size: 14px;
    color: #333;
}

.featured-category-name a {
    color: inherit;
    text-decoration: none;
}

.swiper-button-prev, .swiper-button-next {
    width: 30px;
    height: 30px;
    background-color: rgba(0, 123, 255, 0.1);
    color: #007bff;
    border-radius: 50%;
    top: 35%;
}

.swiper-button-prev::after, .swiper-button-next::after {
    font-size: 16px;
}

</style>
</html>
