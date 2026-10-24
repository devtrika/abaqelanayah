@extends('website.layout')

@section('modern', true)
@section('title', trans('website.cart_title'))

@section('content')
    <div class="sf-container">
        <nav class="sf-breadcrumb" aria-label="breadcrumb">
            <ul>
                <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
                <li>{{ trans('website.cart_title') }}</li>
            </ul>
        </nav>

        <div id="sf-cart-page" class="sf-cartpage">
            <div class="sf-cartpage__empty sf-empty">
                <i class="fa-solid fa-bag-shopping"></i>
                <h2>{{ trans('website.cart_empty') }}</h2>
                <p>{{ trans('website.cart_empty_hint') }}</p>
                <a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.start_shopping') }}</a>
            </div>

            <div class="sf-cartpage__grid">
                <section>
                    <h1 class="sf-listing__title mb-3">{{ trans('website.cart_title') }} <span class="text-muted fs-6">(<span data-cart-count-inline>0</span>)</span></h1>
                    <div class="sf-cartpage__items" data-cart-page-items></div>
                    <a href="{{ route('products.index') }}" class="sf-section__more mt-3 d-inline-flex"><i class="fa-solid fa-arrow-{{ is_rtl() ? 'right' : 'left' }}"></i> {{ trans('website.continue_shopping') }}</a>
                </section>

                <aside class="sf-summary">
                    <h2 class="sf-summary__title">{{ trans('website.order_summary') }}</h2>

                    <form class="sf-coupon" data-coupon-form>
                        <label class="sf-sr-only" for="sf-coupon">{{ trans('website.coupon') }}</label>
                        <input id="sf-coupon" name="coupon" type="text" placeholder="{{ trans('website.coupon_placeholder') }}" autocomplete="off">
                        <button type="submit" class="sf-btn sf-btn--dark sf-btn--sm">{{ trans('website.coupon_apply') }}</button>
                    </form>

                    <div data-cart-shipping></div>

                    <dl class="sf-summary__rows" data-cart-summary></dl>

                    <a href="{{ route('checkout.create') }}" class="sf-btn sf-btn--primary sf-btn--block">{{ trans('website.proceed_checkout') }}</a>
                </aside>
            </div>
        </div>

        @php($crossSells = \App\Facades\Cart::crossSellProducts())
        @if ($crossSells->isNotEmpty())
            <section class="sf-section">
                <div class="sf-section__head"><h2 class="sf-section__title">{{ trans('website.you_may_like') }}</h2></div>
                @include('website.partials.product-rail', ['products' => $crossSells])
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        window.SF.cartPage = {!! json_encode([
            'couponStore' => route('cart.coupon.store'),
            'couponRemove' => route('cart.coupon.destroy'),
            'shipping' => route('cart.shipping_method.store'),
            'i18n' => [
                'subtotal' => trans('website.subtotal'),
                'discount' => trans('website.discount'),
                'shipping' => trans('website.shipping'),
                'shippingChoose' => trans('website.shipping_choose'),
                'vat' => trans('website.vat_included'),
                'total' => trans('website.total'),
                'remove' => trans('website.coupon_remove'),
                'applied' => trans('website.coupon_applied'),
                'unit' => trans('website.unit_price'),
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!};
    </script>
@endpush
