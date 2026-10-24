{{-- Horizontal scrolling row of product cards. $products: iterable of products. --}}
<div class="sf-rail">
    <button type="button" class="sf-rail__nav sf-rail__nav--prev" aria-label="prev"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'right' : 'left' }}"></i></button>
    <div class="sf-rail__track">
        @foreach ($products as $product)
            @include('website.partials.product-card', ['product' => $product])
        @endforeach
    </div>
    <button type="button" class="sf-rail__nav sf-rail__nav--next" aria-label="next"><i class="fa-solid fa-chevron-{{ is_rtl() ? 'left' : 'right' }}"></i></button>
</div>
