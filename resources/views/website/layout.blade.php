{{--
    Storefront layout.

    Pages built with the new design add @section('modern', true) and use Bootstrap 5 + jQuery only.
    Pages that still use the old Vue bundle get the legacy CSS/JS and the #app wrapper.
--}}
@php
    $modern = View::hasSection('modern');
    $rtl = is_rtl();
    $storeName = setting('store_name') ?: ($rtl ? 'عبق العناية' : 'Abaq Elanayah');
@endphp
<!DOCTYPE html>
<html lang="{{ locale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        <meta name="theme-color" content="#ffffff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@hasSection('title')@yield('title') - {{ $storeName }}@else{{ $storeName }}@endif</title>

        @stack('meta')

        @if ($favicon)
            <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        @if ($modern)
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css">
        @else
            <link rel="stylesheet" href="{{ v(theme_asset($rtl ? 'public/css/app.rtl.css' : 'public/css/app.css')) }}">
            <link rel="stylesheet" href="/custom-theme/css/main.css">
            <link rel="stylesheet" href="/swiper.css">
        @endif

        <link rel="stylesheet" href="{{ v(asset('website/css/store.css')) }}">

        @stack('styles')

        {!! setting('custom_header_assets') !!}

        <script>
            window.SF = {!! json_encode([
                'csrf' => csrf_token(),
                'loggedIn' => auth()->check(),
                'cart' => $cart,
                'wishlist' => $wishlist,
                'placeholder' => theme_asset('public/images/image-placeholder.png'),
                'flash' => array_values(array_filter([
                    session('success') ? ['text' => session('success'), 'type' => 'success'] : null,
                    session('error') ? ['text' => session('error'), 'type' => 'error'] : null,
                ])),
                'urls' => [
                    'cartAdd' => route('cart.items.store'),
                    'cartUpdate' => route('cart.items.update', '__id__'),
                    'cartRemove' => route('cart.items.destroy', '__id__'),
                    'wishlistAdd' => route('wishlist.store'),
                    'wishlistRemove' => route('wishlist.destroy', '__id__'),
                    'suggestions' => route('suggestions.index'),
                    'products' => route('products.index'),
                    'product' => route('products.show', '__slug__'),
                    'login' => route('login'),
                    'cookieBar' => route('storefront.cookie_bar.destroy'),
                    'productPrice' => route('products.price.show', '__id__'),
                    'checkout' => route('checkout.create'),
                ],
                'i18n' => [
                    'remove' => trans('website.remove'),
                    'error' => trans('website.error'),
                    'addedToWishlist' => trans('website.added_to_wishlist'),
                    'removedFromWishlist' => trans('website.removed_from_wishlist'),
                    'searchProducts' => trans('website.search_products'),
                    'searchCategories' => trans('website.search_categories'),
                    'searchEmpty' => trans('website.search_no_results'),
                    'searchAll' => trans('website.search_all_results'),
                    'reviewSent' => trans('website.review_sent'),
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!};
        </script>

        @unless ($modern)
            <script>
                window.FleetCart = {
                    baseUrl: '{{ config("app.url") }}',
                    rtl: {{ $rtl ? 'true' : 'false' }},
                    storeName: '{{ $storeName }}',
                    storeLogo: '{{ $logo }}',
                    loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                    isAuthUser: {{ auth()->check() ? 'true' : 'false' }},
                    csrfToken: '{{ csrf_token() }}',
                    stripePublishableKey: '{{ setting("stripe_publishable_key") }}',
                    razorpayKeyId: '{{ setting("razorpay_key_id") }}',
                    cart: {!! $cart !!},
                    wishlist: {!! $wishlist !!},
                    compareList: {!! $compareList !!},
                    langs: {!! json_encode(collect([
                        'storefront::layout.next', 'storefront::layout.prev', 'storefront::layout.search_for_products',
                        'storefront::layout.all_categories', 'storefront::layout.most_searched', 'storefront::layout.category_suggestions',
                        'storefront::layout.product_suggestions', 'storefront::layout.more_results', 'storefront::product_card.out_of_stock',
                        'storefront::product_card.has_offer', 'storefront::product_card.new', 'storefront::product_card.add_to_cart',
                        'storefront::product_card.view_options', 'storefront::product_card.compare', 'storefront::product_card.wishlist',
                        'storefront::product_card.available', 'storefront::product_card.sold', 'storefront::product_card.years',
                        'storefront::product_card.months', 'storefront::product_card.weeks', 'storefront::product_card.days',
                        'storefront::product_card.hours', 'storefront::product_card.minutes', 'storefront::product_card.seconds',
                    ])->mapWithKeys(function ($key) { return [$key => trans($key)]; }), JSON_UNESCAPED_UNICODE) !!},
                };
            </script>
            @routes
        @endunless

        {!! $schemaMarkup->toScript() !!}
        @stack('globals')

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-M593FDGV"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'GTM-M593FDGV');
        </script>
    </head>

    <body class="sf {{ $modern ? 'sf-modern' : 'sf-legacy-page' }}">
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M593FDGV" height="0" width="0" style="display:none;visibility:hidden"></iframe>
        </noscript>

        <a href="#sf-main" class="sf-sr-only">{{ trans('website.home') }}</a>

        @include('website.partials.header', ['storeName' => $storeName])

        <main id="sf-main" class="sf-main">
            @if ($modern)
                @yield('content')
            @else
                <div class="wrapper sf-legacy" id="app">
                    @include('website.layout.breadcrumb')
                    @yield('content')
                </div>
            @endif
        </main>

        @include('website.partials.footer', ['storeName' => $storeName])
        @include('website.partials.bottom-bar')
        @include('website.partials.drawers')

        <div class="sf-toasts" aria-live="polite"></div>

        @if (setting('cookie_bar_enabled') && json_decode(Cookie::get('show_cookie_bar', true)))
            <div class="sf-cookie" role="dialog">
                <i class="fa-solid fa-cookie-bite fs-4"></i>
                <span class="flex-grow-1">{{ trans('website.cookies') }}</span>
                <button type="button" class="sf-btn sf-btn--dark sf-btn--sm" data-cookie-accept>{{ trans('website.got_it') }}</button>
            </div>
        @endif

        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        @if ($modern)
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @endif
        <script src="{{ v(asset('website/js/store.js')) }}"></script>

        @unless ($modern)
            @stack('pre-scripts')
            <script src="https://cdn.jsdelivr.net/npm/swiper@11.1.4/swiper-bundle.min.js" defer></script>
            <script src="/custom-theme/js/main.js" defer></script>
        @endunless

        @stack('scripts')
        {!! setting('custom_footer_assets') !!}
    </body>
</html>
