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

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-M593FDGV"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'GTM-M593FDGV');
        </script>

        @stack('meta')

        @if (is_rtl())
            <link rel="preload" href="{{ v(Theme::url('public/css/app.rtl.css')) }}" as="style">
            <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.rtl.css')) }}">
        @else
            <link rel="preload" href="{{ v(Theme::url('public/css/app.css')) }}" as="style">
            <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.css')) }}">
        @endif

        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
        
        <link rel="stylesheet" href="/custom-theme/css/main.css">
        <link rel="stylesheet" href="/swiper.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">

        @stack('styles')

        <script>
            window.FleetCart = {
                baseUrl: '{{ config("app.url") }}',
                rtl: {{ is_rtl() ? 'true' : 'false' }},
                storeName: '{{ setting("store_name") }}',
                csrfToken: '{{ csrf_token() }}',
                cart: {!! $cart !!},
                wishlist: {!! $wishlist !!}
            };
        </script>

        {!! $schemaMarkup->toScript() !!}
        @stack('globals')
        @routes

        <style>
            .featured-category-name, .swiper-slide p { font-size: 12px !important; }
            .btn-primary { background: #ffdc03 !important; color: #000 !important; font-weight: 500; }
            .step-tabs .step-tab.active { color: #000 !important; background: #ffdc03 !important; }
            /* تحسين أداء الصور */
            .category-img-wrapper img { width: 100%; height: 100%; object-fit: cover; background-color: #fcf594; content-visibility: auto; }
            .category-img-wrapper { width: 90px; height: 90px; border-radius: 50%; overflow: hidden; border: 2px solid #ddd; }
        </style>
    </head>

    <body class="page-template {{ is_rtl() ? 'rtl' : 'ltr' }}" 
          style="--color-primary: #ffdd04;">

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

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.categories-slider', {
                        slidesPerView: 3.5,
                        spaceBetween: 4,
                        lazy: true, // تفعيل الـ Lazy Loading داخل الـ Swiper
                        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        breakpoints: {
                            480: { slidesPerView: 4.5 },
                            768: { slidesPerView: 6 },
                            1024: { slidesPerView: 10 }
                        }
                    });
                }
            });
        </script>

        {!! setting('custom_footer_assets') !!}

        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M593FDGV" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    </body>
</html>