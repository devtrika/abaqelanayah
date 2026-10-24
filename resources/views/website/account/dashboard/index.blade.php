@extends('website.account.layout')

@section('title', trans('website.my_account'))
@section('account_title', trans('website.dashboard'))

@section('account_content')
    <div class="sf-account__hello">
        <h1>{{ trans('website.hello_user', ['name' => $account->first_name]) }}</h1>
        <p>{{ trans('website.account_intro') }}</p>
    </div>

    <div class="sf-stats">
        <a href="{{ route('account.orders.index') }}" class="sf-stat"><i class="fa-solid fa-box"></i><strong>{{ $account->orders()->count() }}</strong><span>{{ trans('website.orders_count') }}</span></a>
        <a href="{{ route('account.wishlist.index') }}" class="sf-stat"><i class="fa-solid fa-heart"></i><strong>{{ $account->wishlist()->count() }}</strong><span>{{ trans('website.wishlist') }}</span></a>
        <a href="{{ route('account.reviews.index') }}" class="sf-stat"><i class="fa-solid fa-star"></i><strong>{{ $account->reviews()->count() }}</strong><span>{{ trans('website.my_reviews') }}</span></a>
    </div>

    <div class="sf-card-box">
        <div class="sf-card-box__head">
            <h2>{{ trans('website.recent_orders') }}</h2>
            <a href="{{ route('account.orders.index') }}" class="sf-section__more">{{ trans('website.all_orders') }}</a>
        </div>
        @forelse ($recentOrders as $order)
            @include('website.account.partials.order-row')
        @empty
            <div class="sf-empty border-0 py-4"><i class="fa-solid fa-box-open"></i><p>{{ trans('website.no_orders') }}</p><a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary sf-btn--sm">{{ trans('website.start_shopping') }}</a></div>
        @endforelse
    </div>
@endsection
