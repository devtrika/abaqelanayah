@extends('website.account.layout')

@section('title', trans('website.my_reviews'))
@section('account_title', trans('website.my_reviews'))

@section('account_content')
    <div class="sf-card-box">
        <div class="sf-card-box__head"><h1>{{ trans('website.my_reviews') }}</h1></div>
        @forelse ($reviews as $review)
            <div class="sf-order-item">
                <img src="{{ $review->product->base_image->path ?: theme_asset('public/images/image-placeholder.png') }}" alt="" loading="lazy">
                <div>
                    <a href="{{ route('products.show', $review->product->slug) }}">{{ $review->product->name }}</a>
                    <div>@include('website.partials.stars', ['value' => $review->rating])</div>
                    <p class="mb-0 small">{{ $review->comment }}</p>
                </div>
                <small class="text-muted">{{ $review->created_at_formatted }}</small>
            </div>
        @empty
            <div class="sf-empty border-0 py-4"><i class="fa-regular fa-star"></i><p>{{ trans('website.no_reviews_yet') }}</p></div>
        @endforelse
    </div>
    @include('website.partials.pagination', ['paginator' => $reviews])
@endsection
