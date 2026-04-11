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
        <link rel="preload" href="{{ v(Theme::url('public/css/app.rtl.css')) }}" as="style">
        <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.rtl.css')) }}">
        @else
        <link rel="preload" href="{{ v(Theme::url('public/css/app.css')) }}" as="style">
        <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.css')) }}">
        @endif

        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
        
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

        <style>
            .featured-category-name, .swiper-slide p { font-size: 12px !important; }
            .btn-primary { background: #ffdc03 !important; color: #000000 !important; font-weight: 500; }
            .step-tabs .step-tab.active { color: #000000 !important; background: #ffdc03 !important; }
            
            /* تحسين CLS للصور والـ Swiper */
            .category-img-wrapper { width: 90px; height: 90px; aspect-ratio: 1/1; background-color: #fcf594; }
            .category-img-wrapper img { width: 100%; height: 100%; object-fit: cover; content-visibility: auto; }
            
            @media (max-width: 768px) {
                .category-img-wrapper { width: 70px; height: 70px; }
            }
        </style>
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
    </body>
</html>