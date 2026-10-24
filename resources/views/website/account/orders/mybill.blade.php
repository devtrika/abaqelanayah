@extends('website.layout')

@section('modern', true)
@section('title', trans('website.invoice') . ' #' . $order->id)

@php
    $logo = \App\Models\File::findOrNew(setting('storefront_header_logo'))->path;
    $fmt = function ($money) use ($order) { return $money->convert($order->currency, $order->currency_rate)->format($order->currency); };
@endphp

@section('content')
    <div class="sf-container pb-4">
        <div class="sf-invoice">
            <div class="sf-invoice__head">
                <div>
                    @if ($logo)
                        <img src="{{ $logo }}" alt="{{ setting('store_name') }}" class="sf-invoice__logo">
                    @else
                        <span class="sf-wordmark">{{ setting('store_name') ?: 'عبق العناية' }}</span>
                    @endif
                    <div class="sf-invoice__store">
                        @if (setting('store_phone'))<div dir="ltr">{{ setting('store_phone') }}</div>@endif
                        @if (setting('store_email'))<div>{{ setting('store_email') }}</div>@endif
                        @if (setting('storefront_address'))<div>{{ setting('storefront_address') }}</div>@endif
                    </div>
                </div>
                <div class="text-end">
                    <h1>{{ trans('website.invoice') }}</h1>
                    <div><span class="text-muted">{{ trans('website.invoice_no') }}:</span> <strong>#{{ $order->id }}</strong></div>
                    <div><span class="text-muted">{{ trans('website.date') }}:</span> {{ $order->created_at->format('Y-m-d H:i') }}</div>
                    <button type="button" class="sf-btn sf-btn--dark sf-btn--sm mt-2 sf-no-print" onclick="window.print()"><i class="fa-solid fa-print"></i> {{ trans('website.print') }}</button>
                </div>
            </div>

            <div class="sf-invoice__customer">
                <strong>{{ trans('website.customer') }}:</strong> {{ $order->billing_full_name }} — <span dir="ltr">{{ $order->customer_phone }}</span> — {{ $order->customer_email }}
                <div class="text-muted">{{ $order->shipping_address_1 ?: $order->billing_address_1 }} {{ $order->shipping_floor ?: $order->billing_floor }}</div>
            </div>

            <table class="sf-invoice__table">
                <thead>
                    <tr><th>{{ trans('website.product') }}</th><th>{{ trans('website.qty') }}</th><th>{{ trans('website.unit_price') }}</th><th>{{ trans('website.line_total') }}</th></tr>
                </thead>
                <tbody>
                    @foreach ($order->products as $item)
                        <tr>
                            <td>
                                {{ $item->name }}
                                @foreach ($item->options as $option)
                                    <small class="d-block text-muted">{{ $option->name }}: {{ $option->values->implode('label', '، ') ?: $option->value }}</small>
                                @endforeach
                            </td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ $fmt($item->unit_price) }}</td>
                            <td>{{ $fmt($item->line_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <dl class="sf-summary__rows sf-order-totals">
                <div class="sf-summary__row"><dt>{{ trans('website.subtotal_excl_vat') }}</dt><dd>{{ $fmt($subtotalwithout) }}</dd></div>
                <div class="sf-summary__row"><dt>{{ trans('website.vat_15') }}</dt><dd>{{ $fmt($taxvalue) }}</dd></div>
                <div class="sf-summary__row"><dt>{{ trans('website.subtotal') }}</dt><dd>{{ $fmt($order->sub_total) }}</dd></div>
                @if ($order->hasShippingMethod())
                    <div class="sf-summary__row"><dt>{{ trans('website.shipping') }} ({{ $order->shipping_method }})</dt><dd>{{ $fmt($order->shipping_cost) }}</dd></div>
                @endif
                @if ($order->hasCoupon())
                    <div class="sf-summary__row is-discount"><dt>{{ trans('website.discount') }} ({{ $order->coupon->code }})</dt><dd>-{{ $fmt($order->discount) }}</dd></div>
                @endif
                <div class="sf-summary__row is-total"><dt>{{ trans('website.total') }}</dt><dd>{{ $fmt($order->total) }}</dd></div>
            </dl>
        </div>
    </div>
@endsection
