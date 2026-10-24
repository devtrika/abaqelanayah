@extends('website.account.layout')

@section('title', trans('website.order') . ' #' . $order->id)
@section('account_title', trans('website.order') . ' #' . $order->id)

@php
    $fmt = function ($money) use ($order) { return $money->convert($order->currency, $order->currency_rate)->format($order->currency); };
    $canRefund = ! in_array($order->status, ['completed', 'refunded', 'refundrequest', 'canceled']);
@endphp

@section('account_content')
    <div class="sf-card-box">
        <div class="sf-card-box__head">
            <div>
                <h1>{{ trans('website.order') }} #{{ $order->id }}</h1>
                <small class="text-muted">{{ $order->created_at->translatedFormat('j F Y - g:i a') }}</small>
            </div>
            <span class="sf-status sf-status--{{ $order->status }}">{{ $order->status() }}</span>
        </div>

        <div class="sf-order-actions">
            @if ($order->print)
                <a href="{{ route('mybill', $order->print) }}" target="_blank" rel="noopener" class="sf-btn sf-btn--ghost sf-btn--sm"><i class="fa-solid fa-file-invoice"></i> {{ trans('website.view_invoice') }}</a>
            @endif
            @if ($canRefund)
                <a href="{{ route('refundorderrequest', $order->id) }}" class="sf-btn sf-btn--ghost sf-btn--sm text-danger" data-confirm="{{ trans('website.refund_confirm') }}"><i class="fa-solid fa-rotate-left"></i> {{ trans('website.refund_request') }}</a>
            @endif
        </div>

        <h2 class="sf-subtitle">{{ trans('website.items') }}</h2>
        <div class="sf-order-items">
            @foreach ($order->products as $item)
                <div class="sf-order-item">
                    <img src="{{ optional($item->product)->base_image->path ?? theme_asset('public/images/image-placeholder.png') }}" alt="" loading="lazy">
                    <div>
                        @if ($item->product)
                            <a href="{{ $item->url() }}">{{ $item->name }}</a>
                        @else
                            <span>{{ $item->name }}</span>
                        @endif
                        @foreach ($item->options as $option)
                            <small class="d-block text-muted">{{ $option->name }}: {{ $option->values->implode('label', '، ') ?: $option->value }}</small>
                        @endforeach
                        <small class="d-block text-muted">{{ $item->qty }} × {{ $fmt($item->unit_price) }}</small>
                    </div>
                    <strong>{{ $fmt($item->line_total) }}</strong>
                </div>
            @endforeach
        </div>

        <dl class="sf-summary__rows sf-order-totals">
            <div class="sf-summary__row"><dt>{{ trans('website.subtotal') }}</dt><dd>{{ $fmt($order->sub_total) }}</dd></div>
            @if ($order->hasShippingMethod())
                <div class="sf-summary__row"><dt>{{ trans('website.shipping') }} ({{ $order->shipping_method }})</dt><dd>{{ $fmt($order->shipping_cost) }}</dd></div>
            @endif
            @if ($order->hasCoupon())
                <div class="sf-summary__row is-discount"><dt>{{ trans('website.discount') }} ({{ $order->coupon->code }})</dt><dd>-{{ $fmt($order->discount) }}</dd></div>
            @endif
            @foreach ($order->taxes as $tax)
                <div class="sf-summary__row"><dt>{{ $tax->name }}</dt><dd>{{ $fmt($tax->order_tax->amount) }}</dd></div>
            @endforeach
            <div class="sf-summary__row is-total"><dt>{{ trans('website.total') }}</dt><dd>{{ $fmt($order->total) }}</dd></div>
        </dl>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="sf-card-box h-100">
                <h2 class="sf-subtitle mt-0">{{ trans('website.delivery_address') }}</h2>
                <address class="sf-address">
                    <strong>{{ $order->shipping_full_name ?: $order->billing_full_name }}</strong><br>
                    {{ $order->shipping_address_1 ?: $order->billing_address_1 }}<br>
                    @if ($order->shipping_address_2 ?: $order->billing_address_2){{ $order->shipping_address_2 ?: $order->billing_address_2 }}<br>@endif
                    @if ($order->shipping_floor ?: $order->billing_floor){{ $order->shipping_floor ?: $order->billing_floor }}<br>@endif
                    {{ $order->shipping_country_name ?: $order->billing_country_name }}
                </address>
            </div>
        </div>
        <div class="col-md-6">
            <div class="sf-card-box h-100">
                <h2 class="sf-subtitle mt-0">{{ trans('website.contact_details') }}</h2>
                <address class="sf-address">
                    <i class="fa-regular fa-envelope fa-fw"></i> {{ $order->customer_email }}<br>
                    <i class="fa-solid fa-phone fa-fw"></i> <span dir="ltr">{{ $order->customer_phone }}</span><br>
                    <i class="fa-regular fa-credit-card fa-fw"></i> {{ $order->payment_method }}
                </address>
                @if ($order->note)
                    <h3 class="sf-subtitle">{{ trans('website.note') }}</h3>
                    <p class="mb-0">{{ $order->note }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
