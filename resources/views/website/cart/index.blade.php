@extends('website.layout')

@section('title', trans('storefront::cart.cart'))

@section('content')
    <cart-index inline-template v-cloak>
        <div class="pb-5">
            <section class="shopping-cart-wrap">
                <div class="container">
                    @include('website.cart.index.steps')

                    <div class="shopping-cart">
                        <div class="shopping-cart-inner" v-if="cartIsNotEmpty">
                            @include('website.cart.index.cart_items')
                            {{-- @include('website.cart.index.coupon') --}}
                        </div>

                        @include('website.cart.index.order_summary')
                    </div>

                    @include('website.cart.index.empty_cart')
                </div>
            </section>

            <landscape-products
                title="{{ trans('storefront::product.you_might_also_like') }}"
                v-if="hasAnyCrossSellProduct"
                :products="crossSellProducts"
            >
            </landscape-products>
        </div>
    </cart-index>
@endsection
