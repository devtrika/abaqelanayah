<div class="col-md-5 col-sm-9">
    <div class="order-shipping-details">
        <h4>{{ trans('storefront::account.view_order.shipping_address') }}</h4>

        <address>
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
        </address>
    </div>
</div>
