@extends('website.account.layout')

@section('title', trans('website.wishlist'))
@section('account_title', trans('website.wishlist'))

@php($products = auth()->user()->wishlist()->forCard()->latest('wish_lists.created_at')->paginate(20))

@section('account_content')
    <div class="sf-card-box__head mb-3"><h1 class="m-0">{{ trans('website.wishlist') }}</h1></div>

    @if ($products->isEmpty())
        <div class="sf-empty"><i class="fa-regular fa-heart"></i><h2>{{ trans('website.wishlist_empty') }}</h2><p>{{ trans('website.wishlist_empty_hint') }}</p><a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.start_shopping') }}</a></div>
    @else
        <div class="sf-grid sf-grid--account">
            @foreach ($products as $product)
                @include('website.partials.product-card', ['product' => $product])
            @endforeach
        </div>
        @include('website.partials.pagination', ['paginator' => $products])
    @endif
@endsection
