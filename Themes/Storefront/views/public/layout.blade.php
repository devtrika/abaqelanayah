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
        
        @stack('meta')

        @if (is_rtl())
        <link rel="preload" href="{{ v(Theme::url('public/css/app.rtl.css')) }}"as="style" onload="this.onload=null;this.rel='stylesheet'">
       <noscript> <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.rtl.css')) }}"></noscript>
        @else
        <link rel="preload" href="{{ v(Theme::url('public/css/app.css')) }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
       <noscript> <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.css')) }}"></noscript>
        @endif

        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
    <link rel="preload" href="/tajawal-v15-arabic-regular.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/custom-theme/css/main.css" as="style">
        <link rel="stylesheet" href="/custom-theme/css/main.css">
        <link rel="preload" href="/swiper.css" as="style">
        <link rel="stylesheet" href="/swiper.css">

        @stack('styles')

        {!! setting('custom_header_assets') !!}
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">

        <script>
            window.FleetCart = {
                baseUrl: '{{ config("app.url") }}',
                rtl: {{ is_rtl() ? 'true' : 'false' }},
                storeName: '{{ setting("store_name") }}',
                storeLogo: '{{ $logo }}',
                loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                isAuthUser: {{ auth()->check() ? 'true' : 'false' }},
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
                    'storefront::layout.category_suggestions': '{{ trans("storefront::layout.category_suggestions") }}',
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

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-M593FDGV"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'GTM-M593FDGV');
</script>
    </head>

    <body class="page-template {{ is_rtl() ? 'rtl' : 'ltr' }}"
          data-theme-color="#{{ $themeColor->getHex() }}"
          style="--color-primary: #ffdd04;
          --color-primary-hover: #{{ $themeColor->darken(8) }};
          --color-primary-transparent: {{ color2rgba($themeColor, 0.8) }};
          --color-primary-transparent-lite: {{ color2rgba($themeColor, 0.3) }};">
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M593FDGV"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
        <div class="wrapper d-flex flex-column justify-content-between" id="app">
            @include('public.layout.header')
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

        @stack('pre-scripts')
        <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js" defer></script>
        <script src="/custom-theme/js/main.js" defer></script>

        @stack('scripts')
        {!! setting('custom_footer_assets') !!}

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.categories-slider', {
                        slidesPerView: 3.5,
                        spaceBetween: 4,
                        lazy: true,
                        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        breakpoints: {
                            0: { slidesPerView: 'auto', spaceBetween: 0 },
                            480: { slidesPerView: 4.5, spaceBetween: 6 },
                            768: { slidesPerView: 6, spaceBetween: 8 },
                            1024: { slidesPerView: 8, spaceBetween: 10 },
                            1280: { slidesPerView: 10, spaceBetween: 12 },
                            1600: { slidesPerView: 15, spaceBetween: 15 }
                        }
                    });
                }
            });
        </script>
<style>
    
    .categories-section {
        position: relative; /* مهم جداً */
        margin-top: 30px; /* مسافة من فوق */
        padding: 0;
    }

    .categories-slider {
        margin-top: 0;
    }

    .categories-slider .swiper-wrapper {
        gap: 6px; /* أقل مسافة بين الصور */
        padding: 0;
        margin: 0;
    }

    .swiper-slide {
        background: transparent;
        box-shadow: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .category-img-wrapper {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #ddd;
        margin: 0;
    }

    .category-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
            /*background-color: #fcf594;*/
    }

    /* Category name */
    .swiper-slide p {
        margin: 4px 0 0 0;
        font-size: 13px;
        text-align: center;
        color: black;
        max-width: 80px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }


    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 13px;
    }
    .swiper-button-next,
    .swiper-button-prev {
        width: 30px;
        height: 30px;
        background-color: black;
        color:#ffdd04;
        border-radius: 50%;
        top: 50%; /* حطهم في النص */
        transform: translateY(-50%); /* علشان يتظبطوا تمام */
        z-index: 10;
    }

    .swiper-button-next {
        right: 5px;
    }

    .swiper-button-prev {
        left: 5px;
    }
    /* موبايل */
    @media (max-width: 768px) {
        .category-img-wrapper {
            width: 70px;
            height: 70px;
        }
        .swiper-button-next,
        .swiper-button-prev {
            display: none !important;
        }
        .swiper-slide p {
            font-size: 12px;
            max-width: 60px;
        }

        .swiper-button-next,
        .swiper-button-prev {
            width: 20px;
            height: 20px;
            color:#ffdd04;
        }
        .swiper-button-next {
            right: 5px;
        }

        .swiper-button-prev {
            left: 5px;
        }
        .swiper-button-next::after,
        .swiper-button-prev::after {
            font-size: 12px;
        }
    }
    .home-slider .slick-arrow.slick-next:before{
        color:black
    }
    .home-slider .slick-arrow.slick-prev:before{
        color:black
    }
    .swiper-wrapper {
        justify-content: center;
    }
@media (max-width: 768px) {
    .swiper-wrapper {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        justify-items: center;
    }

    .swiper-slide {
        width: 100% !important;
        height: auto;
        flex: none !important;
        padding: 0;
        margin: 0;
    }

    .swiper-button-next,
    .swiper-button-prev {
        display: none !important;
    }
}
.product-card img {
    width: 211px !important; /* المقاس اللي جوجل شافه في الموبايل */
    height: 211px !important;
    object-fit: cover; /* عشان الصورة متتمطش لو أبعادها مختلفة */
    aspect-ratio: 1 / 1;
}
/* حجز مكان الصورة المربع قبل ما تتحمل */
.product-card .product-image img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 1 / 1 !important; /* ده بيخلي المتصفح يحجز مربع 183x183 فوراً */
    object-fit: contain;
/*    background-color: #f8f9fa;  لون خلفية خفيف يظهر مكان الصورة وهي بتتحمل */
    display: block;
}

/* حل مشكلة تهنيج الـ Slick Slider */
.slick-track {
    display: flex !important;
    align-items: stretch;
}
.slick-slide {
    height: auto !important;
}
.slick-slide {
    visibility: visible !important; /* اجبر السلايدات تكون معرفة للمتصفح */
}
.slick-cloned {
    pointer-events: none; /* عشان السلايدات المكررة ماتعملش تشتيت */
}img[loading="lazy"] {
    display: block;
    /*aspect-ratio: 1 / 1;*/ 
}
</style>
</html>