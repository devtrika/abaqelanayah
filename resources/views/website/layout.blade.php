{{-- Storefront layout: Bootstrap 5 + jQuery + public/website/{css,js}. --}}
@php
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

        @php($pushedMeta = $__env->yieldPushContent('meta'))
        {!! $pushedMeta !!}
        @unless (str_contains($pushedMeta, 'name="description"'))
            <meta name="description" content="{{ trans('website.store_about') }}">
            <meta property="og:title" content="{{ $storeName }}">
            <meta property="og:description" content="{{ trans('website.store_about') }}">
            <meta property="og:type" content="website">
            <meta property="og:url" content="{{ url()->current() }}">
        @endunless

        @if ($favicon)
            <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
        @endif

        {{-- Everything render-critical is served from this origin (no extra DNS/TLS before first paint). --}}
        <link rel="preload" href="/website/vendor/tajawal/tajawal-400-{{ $rtl ? 'arabic' : 'latin' }}.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/website/vendor/tajawal/tajawal-700-{{ $rtl ? 'arabic' : 'latin' }}.woff2" as="font" type="font/woff2" crossorigin>
        <style>{!! file_get_contents(public_path('website/vendor/tajawal/tajawal.css')) !!}</style>

        <link rel="stylesheet" href="{{ v(asset('website/vendor/bootstrap/bootstrap' . ($rtl ? '.rtl' : '') . '.min.css')) }}">
        <link rel="stylesheet" href="{{ v(asset('website/css/store.css')) }}">

        {{-- Icons are not needed for the first paint. --}}
        <link rel="preload" href="{{ v(asset('website/vendor/fontawesome/css/all.min.css')) }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="{{ v(asset('website/vendor/fontawesome/css/all.min.css')) }}"></noscript>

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

        {!! $schemaMarkup->toScript() !!}
        @stack('globals')

        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'GTM-M593FDGV');

            // Tag Manager (and the pixels it loads) waits until the page has loaded or
            // the visitor interacts, so it does not compete with the first paint.
            (function () {
                var loaded = false;
                var events = ['pointerdown', 'keydown', 'touchstart', 'scroll'];

                function loadTags() {
                    if (loaded) return;
                    loaded = true;
                    events.forEach(function (e) { removeEventListener(e, loadTags); });
                    var s = document.createElement('script');
                    s.async = true;
                    s.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-M593FDGV';
                    document.head.appendChild(s);
                }

                events.forEach(function (e) { addEventListener(e, loadTags, { passive: true }); });
                addEventListener('load', function () { setTimeout(loadTags, 2500); });
            })();
        </script>
    </head>

    <body class="sf">
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M593FDGV" height="0" width="0" style="display:none;visibility:hidden"></iframe>
        </noscript>

        <a href="#sf-main" class="sf-sr-only">{{ trans('website.home') }}</a>

        @include('website.partials.header', ['storeName' => $storeName])

        <main id="sf-main" class="sf-main">
            @yield('content')
        </main>

        @include('website.partials.footer', ['storeName' => $storeName])
        @include('website.partials.bottom-bar')
        @include('website.partials.drawers')

        <div class="sf-toasts" aria-live="polite"></div>

        @if (setting('cookie_bar_enabled') && json_decode(Cookie::get('show_cookie_bar', true)))
            <div class="sf-cookie" role="dialog" aria-label="{{ trans('website.cookies') }}">
                <i class="fa-solid fa-cookie-bite fs-4"></i>
                <span class="flex-grow-1">{{ trans('website.cookies') }}</span>
                <button type="button" class="sf-btn sf-btn--dark sf-btn--sm" data-cookie-accept>{{ trans('website.got_it') }}</button>
            </div>
        @endif

        <script src="{{ v(asset('website/vendor/jquery/jquery-3.7.1.min.js')) }}"></script>
        <script src="{{ v(asset('website/vendor/bootstrap/bootstrap.bundle.min.js')) }}"></script>
        <script src="{{ v(asset('website/js/store.js')) }}"></script>

        @stack('scripts')
        {!! setting('custom_footer_assets') !!}
    </body>
</html>
