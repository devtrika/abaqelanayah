@extends('website.layout')

@section('modern', true)
@section('title', trans('website.checkout_title'))

@php
    $user = auth()->user();
    $defaultCountry = setting('default_country') ?: array_key_first($countries);
    $hasPayment = setting('knet_enabled') || $gateways->isNotEmpty();
@endphp

@section('content')
    <div class="sf-container">
        <nav class="sf-breadcrumb" aria-label="breadcrumb">
            <ul>
                <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
                <li><a href="{{ route('cart.index') }}">{{ trans('website.cart_title') }}</a></li>
                <li>{{ trans('website.checkout_title') }}</li>
            </ul>
        </nav>

        <div id="sf-cart-page" class="sf-cartpage sf-checkout">
            <div class="sf-cartpage__empty sf-empty">
                <i class="fa-solid fa-bag-shopping"></i>
                <h2>{{ trans('website.cart_empty') }}</h2>
                <a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.start_shopping') }}</a>
            </div>

            <form class="sf-cartpage__grid" data-checkout-form novalidate>
                <div class="sf-checkout__main">
                    <h1 class="sf-listing__title mb-3">{{ trans('website.checkout_title') }}</h1>

                    {{-- Contact --}}
                    <section class="sf-panel">
                        <h2 class="sf-panel__title"><span>1</span> {{ trans('website.contact_details') }}</h2>
                        @guest
                            <p class="sf-panel__hint">{{ trans('website.have_account') }} <a href="{{ route('login') }}">{{ trans('website.login') }}</a></p>
                        @endguest
                        <div class="row g-3">
                            <div class="col-md-6">
                                @include('website.checkout.field', ['name' => 'customer_email', 'label' => trans('website.email'), 'type' => 'email', 'value' => $user->email ?? '', 'required' => true, 'attrs' => 'autocomplete=email dir=ltr'])
                            </div>
                            <div class="col-md-6">
                                @include('website.checkout.field', ['name' => 'customer_phone', 'label' => trans('website.phone'), 'type' => 'tel', 'value' => $user->phone ?? '', 'required' => true, 'attrs' => 'autocomplete=tel inputmode=numeric dir=ltr placeholder=05xxxxxxxx'])
                            </div>
                        </div>
                        @guest
                            <label class="sf-check mt-3">
                                <input type="checkbox" name="create_an_account" value="1" data-toggle-target="#sf-account-password">
                                <span>{{ trans('website.create_account') }}</span>
                            </label>
                            <div id="sf-account-password" class="mt-2" hidden>
                                @include('website.checkout.field', ['name' => 'password', 'label' => trans('website.password'), 'type' => 'password', 'required' => true, 'attrs' => 'autocomplete=new-password'])
                            </div>
                        @endguest
                    </section>

                    {{-- Address --}}
                    <section class="sf-panel">
                        <h2 class="sf-panel__title"><span>2</span> {{ trans('website.shipping_address') }}</h2>
                        @include('website.checkout.address', ['prefix' => 'billing', 'user' => $user])

                        <label class="sf-check mt-3">
                            <input type="checkbox" name="ship_to_a_different_address" value="1" data-toggle-target="#sf-shipping-address">
                            <span>{{ trans('website.ship_different') }}</span>
                        </label>
                        <div id="sf-shipping-address" class="mt-3" hidden>
                            @include('website.checkout.address', ['prefix' => 'shipping', 'user' => null])
                        </div>

                        <div class="mt-3">
                            <label class="sf-field__label" for="sf-order-note">{{ trans('website.order_note') }}</label>
                            <textarea id="sf-order-note" name="order_note" rows="2" class="form-control"></textarea>
                        </div>
                    </section>

                    {{-- Shipping method (rendered from the cart) --}}
                    <section class="sf-panel" data-shipping-panel>
                        <h2 class="sf-panel__title"><span>3</span> {{ trans('website.shipping') }}</h2>
                        <div data-cart-shipping></div>
                    </section>

                    {{-- Payment --}}
                    <section class="sf-panel">
                        <h2 class="sf-panel__title"><span>4</span> {{ trans('website.payment_method') }}</h2>

                        @if (setting('knet_enabled'))
                            <label class="sf-radio-card sf-radio-card--pay">
                                <input type="radio" name="payment_method" value="knet" checked>
                                <span>
                                    <strong>{{ trans('website.pay_card') }}</strong>
                                    <small>{{ trans('website.pay_card_hint') }}</small>
                                </span>
                                <img src="/payments.webp" alt="" height="26" loading="lazy">
                            </label>
                        @endif

                        @foreach ($gateways as $name => $gateway)
                            <label class="sf-radio-card sf-radio-card--pay">
                                <input type="radio" name="payment_method" value="{{ $name }}" @checked(! setting('knet_enabled') && $loop->first)>
                                <span>
                                    <strong>{{ $gateway->label }}</strong>
                                    @if ($gateway->description)<small>{{ $gateway->description }}</small>@endif
                                </span>
                            </label>
                        @endforeach

                        @if (setting('stripe_enabled'))
                            <div class="sf-stripe" data-stripe-box hidden>
                                <div class="sf-field__label">{{ trans('website.card_details') }}</div>
                                <div id="sf-stripe-card" class="form-control"></div>
                                <div class="sf-option__error" data-stripe-error hidden></div>
                            </div>
                        @endif

                        @unless ($hasPayment)
                            <div class="sf-alert sf-alert--error">{{ trans('website.no_payment') }}</div>
                        @endunless

                        <div class="sf-option__error" data-error-for="payment_method" hidden></div>
                        <p class="sf-panel__hint mt-2 mb-0"><i class="fa-solid fa-lock"></i> {{ trans('website.secure_payment_note') }}</p>
                    </section>
                </div>

                <aside class="sf-summary">
                    <h2 class="sf-summary__title">{{ trans('website.order_summary') }} (<span data-cart-count-inline>0</span>)</h2>

                    <div class="sf-checkout__items" data-cart-page-items></div>

                    <div class="sf-coupon mt-3" data-coupon-form role="group">
                        <label class="sf-sr-only" for="sf-coupon">{{ trans('website.coupon') }}</label>
                        <input id="sf-coupon" type="text" placeholder="{{ trans('website.coupon_placeholder') }}" autocomplete="off" data-coupon-input>
                        <button type="button" class="sf-btn sf-btn--dark sf-btn--sm" data-coupon-submit>{{ trans('website.coupon_apply') }}</button>
                    </div>

                    <dl class="sf-summary__rows" data-cart-summary></dl>

                    <label class="sf-check sf-terms">
                        <input type="checkbox" name="terms_and_conditions" value="1" required>
                        <span>
                            @if ($termsPageURL && $termsPageURL !== '#')
                                <a href="{{ $termsPageURL }}" target="_blank" rel="noopener">{{ trans('website.terms') }}</a>
                            @else
                                {{ trans('website.terms') }}
                            @endif
                        </span>
                    </label>
                    <div class="sf-option__error" data-error-for="terms_and_conditions" hidden></div>

                    <button type="submit" class="sf-btn sf-btn--primary sf-btn--block sf-checkout__submit" @disabled(! $hasPayment)>
                        <i class="fa-solid fa-lock"></i> {{ trans('website.place_order') }}
                    </button>
                </aside>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if (setting('stripe_enabled'))
        <script src="https://js.stripe.com/v3/"></script>
    @endif
    @if (setting('razorpay_enabled'))
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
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

        window.SF.checkout = {!! json_encode([
            'store' => route('checkout.store'),
            'complete' => route('checkout.complete.show'),
            'confirm' => route('checkout.complete.store', '__id__'),
            'cancel' => route('checkout.payment_canceled.store', '__id__'),
            'termsRequired' => trans('website.terms_required'),
            'stripeKey' => setting('stripe_enabled') ? setting('stripe_publishable_key') : null,
            'razorpayKey' => setting('razorpay_enabled') ? setting('razorpay_key_id') : null,
            'storeName' => setting('store_name'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!};
    </script>
@endpush
