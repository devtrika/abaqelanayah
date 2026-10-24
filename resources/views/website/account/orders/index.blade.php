@extends('website.account.layout')

@section('title', trans('website.my_orders'))
@section('account_title', trans('website.my_orders'))

@section('account_content')
    <div class="sf-card-box">
        <div class="sf-card-box__head"><h1>{{ trans('website.my_orders') }}</h1></div>
        @forelse ($orders as $order)
            @include('website.account.partials.order-row')
        @empty
            <div class="sf-empty border-0 py-4"><i class="fa-solid fa-box-open"></i><p>{{ trans('website.no_orders') }}</p><a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary sf-btn--sm">{{ trans('website.start_shopping') }}</a></div>
        @endforelse
    </div>
    @include('website.partials.pagination', ['paginator' => $orders])
@endsection
