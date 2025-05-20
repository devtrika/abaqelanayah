@extends('public.layout')

@section('title', $product->name)

@push('meta')
    <meta name="title" content="{{ $product->meta->meta_title ?: $product->name }}">
    <meta name="description" content="{{ $product->meta->meta_description ?: $product->short_description }}">
    <meta name="twitter:card" content="summary">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $product->meta->meta_title ?: $product->name }}">
    <meta property="og:description" content="{{ $product->meta->meta_description ?: $product->short_description }}">
    <meta property="og:image" content="{{ $product->base_image->path }}">
    <meta property="og:locale" content="{{ locale() }}">

    @foreach (supported_locale_keys() as $code)
        <meta property="og:locale:alternate" content="{{ $code }}">
    @endforeach

    <meta property="product:price:amount" content="{{ $product->selling_price->convertToCurrentCurrency()->amount() }}">
    <meta property="product:price:currency" content="{{ currency() }}">
@endpush

@push('globals')
    <script>
        FleetCart.langs['storefront::product.reviews'] = 'Reviews';
        FleetCart.langs['storefront::product.related_products'] = '{{ trans("storefront::product.related_products") }}';
    </script>

    {!! $productSchemaMarkup->toScript() !!}
@endpush

{{--
    @section('breadcrumb')
    @if (! $categoryBreadcrumb)
        <li><a href="{{ route('products.index') }}">{{ trans('storefront::products.shop') }}</a></li>
    @endif

    {!! $categoryBreadcrumb !!}

    <li class="active">{{ $product->name }}</li>
@endsection
--}}


@section('content')
    <product-show
            :product="{{ $product }}"
            :review-count="{{ $review->count ?? 0 }}"
            :avg-rating="{{ $review->avg_rating ?? 0 }}"
            inline-template
    >
        <section class="product-details-wrap mt-0">
            {{-- <div class="product-details-top m-0  {{ $product->is_bundle == '1' ?'black-theme':'' }}"> --}}
                <div class="product-details-top m-0">
                <div class="container">
                    <div class="product-details-top-inner align-items-center col-xl-17 mx-auto px-0 product-details-top-inner align-items-center col-xl-17 mx-auto px-0 flex-md-row-reverse">
                        <div class="product-details-info mt-0 d-sm-none">
                            <h1 class="product-name">{{ $product->name }}</h1>
                        </div>
                        @include('public.products.show.images')

                        <div class="product-details-info">
                            <div class="details-info-top pb-0">
                                <h1 class="product-name d-none d-sm-block">{{ $product->name }}</h1>
                                @if($product->short_description)
                                    <div class="brief-description">
                                        {!! $product->short_description !!}
                                    </div>
                                @endif
                                @if (setting('reviews_enabled'))
                                <!-- <product-rating :rating-percent="ratingPercent" :review-count="totalReviews"></product-rating> -->
                                @endif

                                @if ($product->isInStock())
                                    @if ($product->manage_stock)
                                        <div class="availability in-stock">
                                            {{ trans('storefront::product.left_in_stock', ['count' => $product->qty]) }}
                                        </div>
                                    @else
                                        <div class="availability in-stock">
                                            {{ trans('storefront::product.in_stock') }}
                                        </div>
                                    @endif
                                @else
                                    <div class="availability out-of-stock">
                                        {{ trans('storefront::product.out_of_stock') }}
                                    </div>
                                @endif
                            </div>

                            <div class="details-info-middle border-0 pt-0">
                                {{-- bundle-products --}}
                                @if($product->is_bundle =='1')
                                <div class="bundle-products my-4">
                                    @foreach($relatedProducts as $related)
                                    {{-- add class active to the link for active product --}}
                                    <a href="/products/{{$relatedProducts[0]->slug}}" class="product rounded-pill m-1">{{$relatedProducts[0]->name}}</a>
                                    @endforeach
                                </div>
                                @endif
                                {{-- end bundle-products --}}

                                @if($productColors)
                                    <div class="color-options">
                                        @foreach($productColors as $productColor)
                                        <?php $pr = Modules\Product\Entities\Product::where('id',$productColor['other'])->first(); 
                                       
                                        ?>
                                            <label class="option mr-2">
                                                {{--                                            <input type="radio" name="product_color" class="d-none"--}}
                                                {{--                                                   value="lightseagreen"--}}
                                                {{--                                                   checked>--}}
                                                 
                                                <a href="/products/{{$pr->slug}}">
                                                    <span style="background-color: {{$productColor->color}}"></span>
                                                </a>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                <?php $partnershipcode = Cookie::get('partnershipcode'); ?>
                                @if (auth()->check() || $partnershipcode)
                                    <div class="product-price" v-html="price">
                                        {!! $product->formatted_price !!}
                                    </div>
                                @endif
                                {{--                                <div class="product-price d-flex flex-wrap mb-2">--}}
                                {{--                                    <span class="new-price">200KWD</span>--}}
                                {{--                                    <span class="old-price mx-2">| <del>300KWD</del> |</span>--}}
                                {{--                                    <span class="discounلt-value">20% Discount</span>--}}
                                {{--                                </div>--}}

                                <form
                                        @submit.prevent="addToCart"
                                        @input="errors.clear($event.target.name)"
                                        @change="updatePrice"
                                        @nice-select-updated="updatePrice"
                                        id="product-form"
                                >
                                <!-- <div class="product-variants">
                                        @foreach ($product->options as $option)
                                    @includeIf("public.products.show.custom_options.{$option->type}")
                                @endforeach
                                        </div> -->

                                    <div class="details-info-middle-actions flex-row flex-wrap">
                                    <!-- <div class="number-picker">
                                            <label for="qty">{{ trans('storefront::product.quantity') }}</label>

                                            <div class="input-group-quantity">
                                                <input
                                                    type="text"
                                                    :value="cartItemForm.qty"
                                                    min="1"
                                                    max="{{ $product->manage_stock ? $product->qty : '' }}"
                                                    id="qty"
                                                    class="form-control input-number input-quantity"
                                                    @input="updateQuantity($event.target.value)"
                                                    @keydown.up="updateQuantity(cartItemForm.qty + 1)"
                                                    @keydown.down="updateQuantity(cartItemForm.qty - 1)"
                                                >

                                                <span class="btn-wrapper">
                                                    <button type="button" class="btn btn-number btn-plus" data-type="plus"> + </button>
                                                    <button type="button" class="btn btn-number btn-minus" data-type="minus" disabled> - </button>
                                                </span>
                                            </div>
                                        </div> -->

                                        <button
                                                type="submit"
                                                class="btn btn-primary rounded-pill btn-add-to-cart m-0 mr-3"
                                                :class="{'btn-loading': addingToCart }"
                                                {{ $product->isOutOfStock() ? 'disabled' : '' }}
                                        >
                                        <!-- <i class="las la-cart-arrow-down"></i>
                                            {{ trans('storefront::product.add_to_cart') }} -->
                                            {{ trans('storefront::product_card.buy') }}
                                        </button>

                                        <button
                                                class="btn btn-wishlist px-2 mr-3"
                                                :class="{ 'added': inWishlist }"
                                                @click="syncWishlist"
                                                type="button"
                                        >
                                            <i class="la-heart" :class="inWishlist ? 'las' : 'lar'"></i>
                                        <!-- {{ trans('storefront::product.wishlist') }} -->
                                        </button>
@if($product->is_bundle != '1')
@if($product->compare == '1')
                                        <button
                                                class="btn btn-compare px-2"
                                                :class="{ 'added': inCompareList }"
                                                @click="syncCompareList"
                                                type="button"
                                        >
                                            <i class="las la-random"></i>
                                            {{ trans('storefront::product.compare') }}
                                        </button>
@endif
@endif
                                    </div>

                                    {{-- <p class="partners-discount mt-4"><span class="text-white">*</span>
                                         {{ trans('storefront::index.specialoffersforus') }}
                                        
                                        <a href="/partners">
                                        {{ trans('storefront::index.ourpartners') }}
                                        </a></p> --}}
                                </form>
                            </div>

                        <!-- <div class="details-info-bottom">
                                <ul class="list-inline additional-info">
                                    @unless (is_null($product->sku))
                            <li class="sku">
                                <label>{{ trans('storefront::product.sku') }}</label> {{ $product->sku }}
                                    </li>
@endunless

                        @if ($product->categories->isNotEmpty())
                            <li>
                                <label>{{ trans('storefront::product.categories') }}</label>

                                            @foreach ($product->categories as $category)
                                <a href="{{ $category->url() }}">{{ $category->name }}</a>{{ $loop->last ? '' : ',' }}
                            @endforeach
                                    </li>
@endif

                        @if ($product->tags->isNotEmpty())
                            <li>
                                <label>{{ trans('storefront::product.tags') }}</label>

                                            @foreach ($product->tags as $tag)
                                <a href="{{ $tag->url() }}">{{ $tag->name }}</a>{{ $loop->last ? '' : ',' }}
                            @endforeach
                                    </li>
@endif
                                </ul>

                                @include('public.products.show.social_share')
                                </div> -->
                        </div>
                    </div>
                </div>
            {{-- @include('public.products.show.right_sidebar') --}}
            </div>
            {{-- <div class="container">
                <div class="product-details-bottom flex-column-reverse flex-lg-row">
                @include('public.products.show.left_sidebar')

                    <div class="product-details-bottom-inner w-100">
                    <div class="product-details-tab clearfix">
                            <ul class="nav nav-tabs tabs">
                                <li class="nav-item">
                                    <a href="#description" data-toggle="tab" class="nav-link" :class="{ active: activeTab === 'description' }">
                                        {{ trans('storefront::product.description') }}
                            </a>
                        </li>

@if ($product->hasAnyAttribute())
                        <li class="nav-item">
                            <a href="#specification" data-toggle="tab" class="nav-link" :class="{ active: activeTab === 'specification' }">
{{ trans('storefront::product.specification') }}
                                </a>
                            </li>
@endif

                    @if (setting('reviews_enabled'))
                        <li class="nav-item">
                            <a href="#reviews" data-toggle="tab" class="nav-link" :class="{ active: activeTab === 'reviews' }" v-cloak>
                                @{{ $trans('storefront::product.reviews', { count: totalReviews }) }}
                            </a>
                        </li>
@endif
                            </ul>

                            <div class="tab-content">
                                @include('public.products.show.tab_description')
                    @include('public.products.show.tab_specification')
                    @include('public.products.show.tab_reviews')
                            </div>
                        </div>
                        <related-products :products="{{ $relatedProducts }}"></related-products>
                    </div>
                </div>
            </div> --}}
@if(isset($relatedProducts[0]))
            <!-- bundles-offer-section -->
            <section class="bundles-offer-section">
                <div class="container">
                    <div class="row align-items-center">
                        
                        @if($product->is_bundle !='1' && isset($relatedProducts[0])) 
                        <div class="col-lg-7 mb-3">
                            <div class="heading text-center text-md-left">
                                <h4> {{ trans('storefront::index.chooseyourpackage') }}</h4>
                            </div>
                        </div>
 @endif 
                        <div class="col-lg-11 p-0">
                            <div class="bundles">
                                <div class="row flex-column flex-sm-row">
                                    @if(isset($relatedProducts[0]))
                                        <div class="col col-sm-18 col-md-9 mb-3">
                                            <div class="bundle-card card p-2 h-100 d-flex flex-row align-items-center rounded-0">
                                                <a href="/products/{{$relatedProducts[0]->slug}}" class="bundle-image mr-3">
                                                    <img src="{{$relatedProducts[0]->base_image ?  $relatedProducts[0]->base_image->path :''  }}"
                                                         alt="{{$relatedProducts[0]->name}}"
                                                         class="mw-100 mh-100">
                                                </a>
                                                <div class="bundle-info">
                                                    <h5><a href="/products/{{$relatedProducts[0]->slug}}" class="text-dark">{{$relatedProducts[0]->name}}</a>
                                                    </h5>@if (auth()->check() || $partnershipcode)
                                                    <div class="bundle-price d-flex flex-wrap">
                                                        {!!  $relatedProducts[0]->formatted_price !!}
                                                    </div>@endif
                                                    <a href="/products/{{$relatedProducts[0]->slug}}" class="gray-link">Know
                                                        More
                                                        <small><i class="las la-angle-right rotate-180"></i></small>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if(isset($relatedProducts[1]))
                                        <div class="col col-sm-18 col-md-9 mb-3">
                                            <div class="bundle-card card p-2 h-100 d-flex flex-row align-items-center rounded-0">
                                                <a href="/products/{{$relatedProducts[1]->slug}}" class="bundle-image mr-3">
                                                    <img src="{{$relatedProducts[1]->base_image ?  $relatedProducts[1]->base_image->path :''  }}"
                                                         alt="{{$relatedProducts[1]->name}}"
                                                         class="mw-100 mh-100">
                                                </a>
                                                <div class="bundle-info">
                                                    <h5><a href="/products/{{$relatedProducts[1]->slug}}" class="text-dark">{{$relatedProducts[1]->name}}</a>
                                                    </h5>@if (auth()->check() || $partnershipcode)
                                                    <div class="bundle-price d-flex flex-wrap">
                                                        {!!  $relatedProducts[1]->formatted_price !!}
                                                    </div>@endif
                                                    <a href="/products/{{$relatedProducts[1]->slug}}" class="gray-link">Know
                                                        More
                                                        <small><i class="las la-angle-right rotate-180"></i></small>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            <!-- end bundles-offer-section -->

            {{-- apps-section --}}
            @if($product->banner == '1')
            <section class="apps-section col-xl-16 mx-auto pt-4 pb-1">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8 mb-3 mb-sm-4">
                            <div class="apps-images d-flex justify-content-center align-items-end flwx-wrap">
                                <div class="app-image mx-2">
                                    <img src="/custom-theme/images/apps/Microsoft-Teams.png" alt="app image" class="mw-100">
                                </div>
            
                                <div class="app-image mx-2">
                                    <img src="/custom-theme/images/apps/Microsoft-Office.png" alt="app image" class="mw-100">
                                </div>
    
                                <div class="app-image mx-2">
                                    <img src="/custom-theme/images/apps/zoom.png" alt="app image" class="mw-100">
                                </div>
    
                                <div class="app-image mx-2">
                                    <img src="/custom-theme/images/apps/google-meet.png" alt="app image" class="mw-100">
                                </div>
    
                                <div class="app-image mx-2">
                                    <img src="/custom-theme/images/apps/google-classroom.png" alt="app image" class="mw-100">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-10 mb-3 mb-sm-4">
                            <div class="text-content">
                                <h3 class="heading font-weight-bold text-center text-lg-left">
                                    {{ trans('storefront::index.enjohoffersbundles') }}
                                    
                                </h3>
                            </div>
                        </div>
                    </div>                
                </div>
            </section>
            @endif
            {{-- end apps-section --}}
            
            <div class="product-details-container">
                {!! $product->description !!}
            </div>

            <!-- bundle section -->
            <section class="bundle-section black-bundle">
                <div class="container">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-image-container">
                            <!-- bundle-image -->
                            <div class="bundle-image text-center">
                                <img src="{{$product->base_image ?  $product->base_image->path :''  }}"
                                        alt="{{$product->name}}" class="mw-100">
                            </div>
                            <!-- endbundle-image -->
                        </div>

                        <!-- bundle-desc -->
                        <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-desc-container">
                            <div class="bundle-desc">
                                <h2 class="bundle-name heading-md mb-3"><a href="/products/{{$product->slug}}" class="text-white">{{ $product->name }}</a></h2>
                                <ul class="features-list pl-3">
                                    @if($product->short_description)
                                        <li class="feature-item font-weight-normal">{{$product->short_description}}
                                        </li>
                                    @endif
                                </ul>@if (auth()->check() || $partnershipcode)
                                <div class="bundle-price d-flex flex-wrap h6 mt-4">
                                    {!!  $product->formatted_price !!}
                                </div>@endif

                                <form
                                    @submit.prevent="addToCart"
                                    @input="errors.clear($event.target.name)"
                                    @change="updatePrice"
                                    @nice-select-updated="updatePrice"
                                    class="product-details-top p-0 m-0"
                                >
                                    <div class="product-details-info details-info-middle-actions flex-row flex-wrap w-auto p-0 mt-3">

                                        <button
                                                type="submit"
                                                class="btn btn-primary rounded-pill btn-add-to-cart m-0 mr-3"
                                                :class="{'btn-loading': addingToCart }"
                                                {{ $product->isOutOfStock() ? 'disabled' : '' }}
                                        >
                                            {{ trans('storefront::product_card.buy') }}
                                        </button>

                                        <button
                                                class="btn btn-wishlist px-2 mr-3"
                                                :class="{ 'added': inWishlist }"
                                                @click="syncWishlist"
                                                type="button"
                                        >
                                            <i class="la-heart" :class="inWishlist ? 'las' : 'lar'"></i>
                                        </button>
                                        @if($product->is_bundle != '1')
                                        @if($product->compare == '1')
                                            <button
                                                    class="btn btn-compare px-2"
                                                    :class="{ 'added': inCompareList }"
                                                    @click="syncCompareList"
                                                    type="button"
                                            >
                                                <i class="las la-random"></i>
                                                {{ trans('storefront::product.compare') }}
                                            </button>
                                        @endif
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- end bundle-desc -->
                    </div>
                </div>
            </section>
            <!-- end bundle section -->


            <!-- bundle section -->
            {{-- @if(isset($relatedProducts[2]))
                <section class="bundle-section black-bundle">
                    <div class="container">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-image-container">
                                <!-- bundle-image -->
                                <div class="bundle-image text-center">
                                    <img src="{{$relatedProducts[2]->base_image ?  $relatedProducts[2]->base_image->path :''  }}"
                                         alt="{{$relatedProducts[2]->name}}" class="mw-100">
                                </div>
                                <!-- endbundle-image -->
                            </div>

                            <!-- bundle-desc -->
                            <div class="col-sm-14 col-md-8 col-xl-7 m-b-30 bundle-desc-container">
                                <div class="bundle-desc">
                                    <h2 class="bundle-name heading-md mb-3"><a href="/products/{{$relatedProducts[2]->slug}}" class="text-white">{{$relatedProducts[2]->name}}</a></h2>
                                    <ul class="features-list pl-3">
                                        @if($relatedProducts[2]->short_description)
                                            <li class="feature-item font-weight-normal">{{$relatedProducts[2]->short_description}}
                                            </li>
                                        @endif
                                    </ul> @if (auth()->check()||$partnershipcode)
                                    <div class="bundle-price d-flex flex-wrap h6 mt-4">
                                        {!!  $relatedProducts[2]->formatted_price !!}
                                    </div>@endif
                                    <div class="bundle-actions mt-3">
                                        <button class="btn btn-primary rounded-pill mr-3 buy-bundle-btn" data-id="{{$relatedProducts[2]->id}}">Buy Now</button>
                                        <a href="/products/{{$relatedProducts[2]->slug}}" class="gray-link h6 m-0">Know
                                            more
                                            <small><i class="las la-angle-right rotate-180"></i></small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- end bundle-desc -->
                        </div>
                    </div>
                </section>
        @endif --}}
        <!-- end bundle section -->

<!--             top products 
            <section class="top-products">
                <div class="container">
                    <h2 class="heading-md text-center mb-4">Top Products</h2>

                    <div class="grid-view-products col-xl-15 mx-auto p-0">
                         should display top four products
                            you could use product-card component
                            i used html just for test 

                        <div class="col" v-for="i in 4">
                            <div class="product-card">
                                <div class="product-card-top">
                                    <a href="https://fleetcart.envaysoft.com/en/products/meolin-charm-creative-twisted-crystal-pendant-necklace-fashion-stylish"
                                       class="product-image"><img
                                                src="https://fleetcart.envaysoft.com/storage/media/2M83s7WSSIzNhPps7tDDLihAaftXeQJ0v5k2ojDd.webp"
                                                alt="product image" class=""></a>


                                    <ul class="list-inline product-badge">
                                        <li class="badge badge-success">
                                            Discount -11%
                                        </li>
                                    </ul>
                                </div>
                                <div class="product-card-middle">
                                    <a href="https://fleetcart.envaysoft.com/en/products/meolin-charm-creative-twisted-crystal-pendant-necklace-fashion-stylish"
                                       class="product-name">
                                        <h6 class="text-center">Meolin Charm Creative Twisted Crystal
                                            Pendant Necklace Fashion Stylish</h6>
                                    </a>

                                    <div
                                            class="product-price product-price-clone m-auto text-center d-block">
                                        SAR&nbsp;13.35 <span class="previous-price">SAR&nbsp;15.00</span>
                                    </div>

                                </div>
                                <div class="d-flex actions mt-1 flex-wrap justify-content-center">
                                    <button class="btn mt-1 buy-btn col">Buy</button>
                                    <button title="Wishlist" class="btn mt-1 wishlist-btn mx-1"><i
                                                class="la-heart lar"></i></button>
                                    <button title="Compare"
                                            class="btn mt-1 compare-btn col">Compare
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
             end top products -->
        </section>
    </product-show>
@endsection

@push('scripts')
    <script src="{{ v(Theme::url('public/js/flatpickr.js')) }}"></script>
@endpush
