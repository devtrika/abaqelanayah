<div class="address-information-wrapper">
    <h3 class="section-title">{{ trans('order::orders.address_information') }}</h3>

    <div class="row">
        <div class="col-md-6">
            <div class="billing-address">
                <h4 class="pull-left">{{ trans('order::orders.billing_address') }}</h4>

                <span>
                    {{ $order->billing_full_name }}
                    <br>
                    {{ $order->billing_address_1 }}
                    <br>

                    @if ($order->billing_address_2)
                    {{ $order->billing_address_2 }}
                    <br>
                    @endif

                    {{ \Modules\Page\Entities\City::where('id',$order->billing_city)->first()['name'] }},
                    {{  \Modules\Page\Entities\Region::where('id',$order->billing_region)->first()['name']}},
                    {{$order->billing_block}},
                    {{$order->billing_street}},
                    {{$order->billing_avenue}},
                    {{$order->billing_building}},
                    {{$order->billing_floor}},
                    {{$order->billing_flat}}
                    <br>
                    {{ $order->billing_country_name }}
                </span>
            </div>
        </div>

        <div class="col-md-6">
            <div class="shipping-address">
                <h4 class="pull-left">{{ trans('order::orders.shipping_address') }}</h4>

                <span>
                    {{ $order->shipping_full_name }}
                    <br>
                    {{ $order->shipping_address_1 }}
                    <br>

                    @if ($order->shipping_address_2)
                    {{ $order->shipping_address_2 }}
                    <br>
                    @endif

                    {{ \Modules\Page\Entities\City::where('id',$order->shipping_city)->first()['name'] }},
                    {{  \Modules\Page\Entities\Region::where('id',$order->shipping_region)->first()['name']}},
                    {{$order->shipping_block}},
                    {{$order->shipping_street}},
                    {{$order->shipping_avenue}},
                    {{$order->shipping_building}},
                    {{$order->shipping_floor}},
                    {{$order->shipping_flat}}
                    <br>
                    {{ $order->shipping_country_name }}
                </span>
            </div>
        </div>
    </div>
</div>
