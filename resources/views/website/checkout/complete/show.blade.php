@extends('website.layout')

@section('modern', true)
@section('title', trans('website.order_placed'))

@section('content')
    <div class="sf-container">
        <section class="sf-done">
            <div class="sf-done__icon"><i class="fa-solid fa-check"></i></div>
            <h1>{{ trans('website.order_placed') }}</h1>
            <p>{{ trans('website.order_thanks') }}</p>
            <div class="sf-done__number">
                <span>{{ trans('website.order_number') }}</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div class="sf-done__actions">
                <a href="{{ route('mybill', $order->print) }}" target="_blank" rel="noopener" class="sf-btn sf-btn--dark"><i class="fa-solid fa-file-invoice"></i> {{ trans('website.view_invoice') }}</a>
                @auth
                    <a href="{{ route('account.orders.index') }}" class="sf-btn sf-btn--ghost">{{ trans('website.track_orders') }}</a>
                @endauth
                <a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.continue_shopping') }}</a>
            </div>
        </section>
    </div>
@endsection
