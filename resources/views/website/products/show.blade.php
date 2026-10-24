@extends('website.layout')

@section('modern', true)
@section('title', $product->name)

@push('meta')
    <meta name="title" content="{{ $product->meta->meta_title ?: $product->name }}">
    <meta name="description" content="{{ $product->meta->meta_description ?: strip_tags($product->short_description) }}">
    <meta name="twitter:card" content="summary">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $product->meta->meta_title ?: $product->name }}">
    <meta property="og:description" content="{{ $product->meta->meta_description ?: strip_tags($product->short_description) }}">
    <meta property="og:image" content="{{ $product->base_image->path }}">
    <meta property="og:locale" content="{{ locale() }}">
    @foreach (supported_locale_keys() as $code)
        <meta property="og:locale:alternate" content="{{ $code }}">
    @endforeach
    <meta property="product:price:amount" content="{{ $product->selling_price->convertToCurrentCurrency()->amount() }}">
    <meta property="product:price:currency" content="{{ currency() }}">
@endpush

@push('globals')
    {!! $productSchemaMarkup->toScript() !!}
@endpush

@php
    $images = collect([$product->base_image])->merge($product->additional_images)->filter(function ($image) { return $image->path; })->values();
    $price = $product->price->convertToCurrentCurrency();
    $selling = $product->selling_price->convertToCurrentCurrency();
    $onSale = $product->hasSpecialPrice() && $selling->amount() < $price->amount();
    $discount = $onSale && $price->amount() > 0 ? round(100 - $selling->amount() / $price->amount() * 100) : 0;
    $outOfStock = $product->isOutOfStock();
    $rating = $review ? round((float) $review->avg_rating, 1) : 0;
    $reviewCount = $review ? (int) $review->count : 0;
    $category = $product->categories->first();
    $reviews = setting('reviews_enabled') ? $product->reviews()->latest()->take(10)->get() : collect();
    $shareUrl = urlencode(url()->current());
@endphp

@section('content')
    <div class="sf-container">
        <nav class="sf-breadcrumb" aria-label="breadcrumb">
            <ul>
                <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
                @if ($category)
                    <li><a href="{{ $category->url() }}">{{ $category->name }}</a></li>
                @endif
                <li>{{ $product->name }}</li>
            </ul>
        </nav>

        <div class="sf-pdp">
            {{-- Gallery --}}
            <div class="sf-pdp__gallery {{ $images->count() > 1 ? 'sf-pdp__gallery--multi' : '' }}">
                <div class="sf-pdp__main">
                    <img
                        src="{{ $images->first()->path ?? theme_asset('public/images/image-placeholder.png') }}"
                        alt="{{ $product->name }}"
                        width="700"
                        height="700"
                        fetchpriority="high"
                        data-main-image
                    >
                    @if ($onSale)
                        <span class="sf-tag sf-tag--sale sf-pdp__badge">-{{ $discount }}%</span>
                    @endif
                    @if ($images->count() > 1)
                        <button type="button" class="sf-pdp__nav sf-pdp__nav--prev" data-gallery-step="-1" aria-label="{{ trans('website.previous_image') }}"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'right' : 'left' }}"></i></button>
                        <button type="button" class="sf-pdp__nav sf-pdp__nav--next" data-gallery-step="1" aria-label="{{ trans('website.next_image') }}"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'left' : 'right' }}"></i></button>
                        <span class="sf-pdp__count" data-gallery-count>1 / {{ $images->count() }}</span>
                    @endif
                </div>
                @if ($images->count() > 1)
                    <div class="sf-pdp__thumbs" data-gallery-thumbs>
                        @foreach ($images as $image)
                            <button type="button" class="sf-pdp__thumb {{ $loop->first ? 'is-active' : '' }}" data-thumb="{{ $image->path }}" aria-label="{{ trans('website.image_n', ['n' => $loop->iteration]) }}">
                                <img src="{{ $image->path }}" alt="" loading="lazy" width="80" height="80">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="sf-pdp__info">
                @if ($product->brand && $product->brand->name)
                    <a href="{{ $product->brand->url() }}" class="sf-pdp__brand">{{ $product->brand->name }}</a>
                @endif

                <h1 class="sf-pdp__title">{{ $product->name }}</h1>

                @if (setting('reviews_enabled'))
                    <a href="#sf-tab-reviews" class="sf-pdp__rating" data-open-tab="reviews">
                        @include('website.partials.stars', ['value' => $rating])
                        <span>{{ trans('website.reviews_count', ['count' => $reviewCount]) }}</span>
                    </a>
                @endif

                <div class="sf-pdp__price">
                    <div class="sf-pdp__price-now" data-product-price>
                        {{ $onSale ? $selling->format() : $price->format() }}
                        @if ($onSale)
                            <span class="sf-pdp__price-old">{{ $price->format() }}</span>
                        @endif
                    </div>
                    @if ($onSale)
                        <span class="sf-pdp__save">{{ trans('website.save_amount', ['amount' => $price->subtract($selling)->format()]) }}</span>
                    @endif
                    <small class="sf-pdp__tax">{{ trans('website.tax_included') }}</small>
                </div>

                @if ($product->short_description)
                    <div class="sf-pdp__short">{!! $product->short_description !!}</div>
                @endif

                @if ($productColors && $productColors->isNotEmpty())
                    <div class="sf-pdp__colors">
                        @foreach ($productColors as $productColor)
                            @php($colorProduct = \App\Models\Product::select('id', 'slug')->find($productColor['other']))
                            @if ($colorProduct)
                                <a href="{{ route('products.show', $colorProduct->slug) }}" class="sf-swatch {{ $colorProduct->id === $product->id ? 'is-active' : '' }}" style="--swatch: {{ $productColor->color }}" aria-label="{{ $productColor->color }}"></a>
                            @endif
                        @endforeach
                    </div>
                @endif

                <form class="sf-pdp__form" data-product-form data-product-id="{{ $product->id }}" data-has-options="{{ $product->options->isNotEmpty() ? 1 : 0 }}" data-on-sale="{{ $onSale ? 1 : 0 }}" novalidate>
                    @foreach ($product->options as $option)
                        @include('website.products.show.option', ['option' => $option])
                    @endforeach

                    <div class="sf-pdp__buy">
                        <div class="sf-qty sf-qty--lg" data-product-qty>
                            <button type="button" data-qty-step="-1" aria-label="-"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" name="qty" value="1" min="1" @if ($product->manage_stock) max="{{ $product->qty }}" @endif aria-label="{{ trans('website.quantity') }}">
                            <button type="button" data-qty-step="1" aria-label="+"><i class="fa-solid fa-plus"></i></button>
                        </div>

                        @if ($outOfStock)
                            <button type="button" class="sf-btn sf-btn--ghost flex-grow-1" disabled>{{ trans('website.out_of_stock') }}</button>
                        @else
                            <button type="submit" class="sf-btn sf-btn--primary flex-grow-1" data-add-button>
                                <i class="fa-solid fa-bag-shopping"></i> {{ trans('website.add_to_cart') }}
                            </button>
                        @endif

                        <button type="button" class="sf-icon-btn sf-pdp__wish" data-wishlist="{{ $product->id }}" aria-label="{{ trans('website.wishlist') }}">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>

                    @unless ($outOfStock)
                        <button type="button" class="sf-btn sf-btn--dark sf-btn--block" data-buy-now>{{ trans('website.buy_now') }}</button>
                    @endunless
                </form>

                <ul class="sf-pdp__meta">
                    <li>
                        <span>{{ trans('website.quantity') }}</span>
                        @if ($outOfStock)
                            <strong class="text-danger">{{ trans('website.out_of_stock') }}</strong>
                        @else
                            <strong class="text-success"><i class="fa-solid fa-circle-check"></i> {{ trans('website.in_stock') }}</strong>
                        @endif
                    </li>
                    @if ($product->sku)
                        <li><span>{{ trans('website.sku') }}</span><strong>{{ $product->sku }}</strong></li>
                    @endif
                    @if ($product->serialnumber)
                        <li><span>{{ trans('admin::dashboard.serialnumber') }}</span><strong>{{ $product->serialnumber }}</strong></li>
                    @endif
                    @if ($category)
                        <li><span>{{ trans('website.category') }}</span><a href="{{ $category->url() }}">{{ $category->name }}</a></li>
                    @endif
                </ul>

                <div class="sf-pdp__trust">
                    <div><i class="fa-solid fa-shield-halved"></i> {{ trans('website.secure_checkout') }}</div>
                    <div><i class="fa-solid fa-truck-fast"></i> {{ trans('website.fast_delivery') }}</div>
                    <div><i class="fa-solid fa-certificate"></i> {{ trans('website.original_guarantee') }}</div>
                </div>

                <div class="sf-pdp__share">
                    <span>{{ trans('website.share') }}</span>
                    <a href="https://wa.me/?text={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <button type="button" data-copy-link="{{ url()->current() }}" aria-label="copy"><i class="fa-solid fa-link"></i></button>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <section class="sf-pdp__tabs" data-sf-tabs>
            <div class="sf-tabs" role="tablist">
                <button type="button" class="sf-tab is-active" role="tab" data-sf-tab="description">{{ trans('website.description') }}</button>
                @if ($product->hasAnyAttribute())
                    <button type="button" class="sf-tab" role="tab" data-sf-tab="specifications">{{ trans('website.specifications') }}</button>
                @endif
                @if (setting('reviews_enabled'))
                    <button type="button" class="sf-tab" role="tab" data-sf-tab="reviews" id="sf-tab-reviews">{{ trans('website.reviews') }} ({{ $reviewCount }})</button>
                @endif
            </div>

            <div data-sf-pane="description" class="sf-prose">{!! $product->description !!}</div>

            @if ($product->hasAnyAttribute())
                <div data-sf-pane="specifications" hidden>
                    @foreach ($product->attributeSets as $attributeSet => $attributes)
                        <h3 class="sf-spec__group">{{ $attributeSet }}</h3>
                        <table class="sf-spec">
                            @foreach ($attributes as $attribute)
                                <tr><th>{{ $attribute->name }}</th><td>{{ $attribute->values->implode('value', '، ') }}</td></tr>
                            @endforeach
                        </table>
                    @endforeach
                </div>
            @endif

            @if (setting('reviews_enabled'))
                <div data-sf-pane="reviews" hidden>
                    @include('website.products.show.reviews')
                </div>
            @endif
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="sf-section">
                <div class="sf-section__head"><h2 class="sf-section__title">{{ trans('website.related_products') }}</h2></div>
                @include('website.partials.product-rail', ['products' => $relatedProducts])
            </section>
        @endif

        @if ($upSellProducts->isNotEmpty())
            <section class="sf-section">
                <div class="sf-section__head"><h2 class="sf-section__title">{{ trans('website.you_may_like') }}</h2></div>
                @include('website.partials.product-rail', ['products' => $upSellProducts])
            </section>
        @endif
    </div>

    {{-- Sticky add to cart on mobile --}}
    @unless ($outOfStock)
        <div class="sf-pdp__sticky">
            <div>
                <div class="sf-pdp__sticky-name">{{ $product->name }}</div>
                <strong data-product-price-short>{{ $onSale ? $selling->format() : $price->format() }}</strong>
            </div>
            <button type="button" class="sf-btn sf-btn--primary" data-sticky-add><i class="fa-solid fa-bag-shopping"></i> {{ trans('website.add_to_cart') }}</button>
        </div>
    @endunless
@endsection
