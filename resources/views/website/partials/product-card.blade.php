{{--
    Product card.

    $product: an App\Models\Product (forCard scope) or the array returned by Product::clean().
--}}
@php
    $p = json_decode(json_encode($product), true);

    $money = function ($value) {
        return $value['inCurrentCurrency']['formatted'] ?? ($value['formatted'] ?? null);
    };

    $price = (float) ($p['price']['amount'] ?? 0);
    $special = isset($p['special_price']['amount']) ? (float) $p['special_price']['amount'] : null;
    $onSale = $special !== null && $special > 0 && $special < $price;
    $discount = $onSale && $price > 0 ? round(100 - ($special / $price * 100)) : 0;
    $outOfStock = ! empty($p['is_out_of_stock']);
    $hasOptions = ($p['options_count'] ?? 0) > 0;
    // A product saved without a slug must not take the whole listing page down.
    $url = filled($p['slug'] ?? null) ? route('products.show', $p['slug']) : route('products.index');
    $image = $p['base_image']['path'] ?? null;

    // The first cards on a page are above the fold on phones: load them right away.
    $cardNumber = request()->attributes->get('sf_cards', 0) + 1;
    request()->attributes->set('sf_cards', $cardNumber);
@endphp

<article class="sf-card {{ $outOfStock ? 'is-out' : '' }}">
    <a href="{{ $url }}" class="sf-card__media" tabindex="-1" aria-hidden="true">
        <img
            src="{{ $image ?: theme_asset('public/images/image-placeholder.png') }}"
            alt=""
            width="300"
            height="300"
            @if ($cardNumber <= 2) fetchpriority="{{ $cardNumber === 1 ? 'high' : 'auto' }}" @else loading="lazy" @endif
            decoding="async"
        >
        <span class="sf-card__badges">
            @if ($outOfStock)
                <span class="sf-tag sf-tag--out">{{ trans('website.out_of_stock') }}</span>
            @elseif ($onSale)
                <span class="sf-tag sf-tag--sale">-{{ $discount }}%</span>
            @endif
            @if (! empty($p['is_new']) && ! $outOfStock)
                <span class="sf-tag sf-tag--new">{{ trans('website.new') }}</span>
            @endif
        </span>
    </a>

    <button type="button" class="sf-card__wish" data-wishlist="{{ $p['id'] }}" aria-label="{{ trans('website.wishlist') }}" aria-pressed="false">
        <i class="fa-regular fa-heart"></i>
    </button>

    <div class="sf-card__body">
        <h3 class="sf-card__name"><a href="{{ $url }}">{{ $p['name'] ?? '' }}</a></h3>

        <div class="sf-card__price">
            @if ($onSale)
                <span class="sf-card__price-now">{{ $money($p['special_price']) }}</span>
                <span class="sf-card__price-old">{{ $money($p['price']) }}</span>
            @else
                <span class="sf-card__price-now">{{ $money($p['price']) }}</span>
            @endif
        </div>

        @if ($outOfStock)
            <button type="button" class="sf-btn sf-btn--ghost sf-btn--sm sf-card__cta" disabled>{{ trans('website.out_of_stock') }}</button>
        @elseif ($hasOptions)
            <a href="{{ $url }}" class="sf-btn sf-btn--ghost sf-btn--sm sf-card__cta">{{ trans('website.choose_options') }}</a>
        @else
            <button type="button" class="sf-btn sf-btn--primary sf-btn--sm sf-card__cta" data-add-to-cart="{{ $p['id'] }}">
                <i class="fa-solid fa-bag-shopping"></i> {{ trans('website.add_to_cart') }}
            </button>
        @endif
    </div>
</article>
