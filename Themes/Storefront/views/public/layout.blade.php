<!DOCTYPE html>
<html lang="{{ locale() }}">
    <head>
        <base href="{{ config('app.url') }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

        <title>
            @hasSection('title')
            @yield('title') - {{ setting('store_name') }}
            @else
            {{ setting('store_name') }}
            @endif
        </title>
        <!-- Google Tag Manager -->
        <script>(function(w, d, s, l, i){w[l] = w[l] || []; w[l].push({'gtm.start':
                    new Date().getTime(), event:'gtm.js'}); var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s), dl = l != 'dataLayer'?'&l=' + l:''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-KL5LWDM');</script>
        <!-- End Google Tag Manager -->
        @stack('meta')

        <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500&display=swap" rel="stylesheet">

        @if (is_rtl())
        <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.rtl.css')) }}">
        @else
        <link rel="stylesheet" href="{{ v(Theme::url('public/css/app.css')) }}">
        @endif

        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">

        <!-- custom style -->
        <link rel="stylesheet" href="/custom-theme/css/main.css">
        @stack('styles')

        {!! setting('custom_header_assets') !!}
        <script>
            window.FleetCart = {
            baseUrl: '{{ config("app.url") }}',
                    rtl: {{ is_rtl() ? 'true' : 'false' }},
                    storeName: '{{ setting("store_name") }}',
                    storeLogo: '{{ $logo }}',
                    loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                    isAuthUser: {{ auth()->check()  ? 'true' : 'false' }},
                    csrfToken: '{{ csrf_token() }}',
                    stripePublishableKey: '{{ setting("stripe_publishable_key") }}',
                    razorpayKeyId: '{{ setting("razorpay_key_id") }}',
                    cart: {!! $cart !!},
                    wishlist: {!! $wishlist !!},
                    compareList: {!! $compareList !!},
                    langs: {
                    'storefront::layout.next': '{{ trans("storefront::layout.next") }}',
                            'storefront::layout.prev': '{{ trans("storefront::layout.prev") }}',
                            'storefront::layout.search_for_products': '{{ trans("storefront::layout.search_for_products") }}',
                            'storefront::layout.all_categories': '{{ trans("storefront::layout.all_categories") }}',
                            'storefront::layout.most_searched': '{{ trans("storefront::layout.most_searched") }}',
                            'storefront::layout.search_for_products': '{{ trans("storefront::layout.search_for_products") }}',
                            'storefront::layout.category_suggestions': '{{ trans("storefront::layout.category_suggestions") }}',
                            'storefront::layout.product_suggestions': '{{ trans("storefront::layout.product_suggestions") }}',
                            'storefront::layout.product_suggestions': '{{ trans("storefront::layout.product_suggestions") }}',
                            'storefront::layout.more_results': '{{ trans("storefront::layout.more_results") }}',
                            'storefront::product_card.out_of_stock': '{{ trans("storefront::product_card.out_of_stock") }}',
                            'storefront::product_card.has_offer': '{{ trans("storefront::product_card.has_offer") }}',
                            'storefront::product_card.new': '{{ trans("storefront::product_card.new") }}',
                            'storefront::product_card.add_to_cart': '{{ trans("storefront::product_card.add_to_cart") }}',
                            'storefront::product_card.view_options': '{{ trans("storefront::product_card.view_options") }}',
                            'storefront::product_card.compare': '{{ trans("storefront::product_card.compare") }}',
                            'storefront::product_card.wishlist': '{{ trans("storefront::product_card.wishlist") }}',
                            'storefront::product_card.available': '{{ trans("storefront::product_card.available") }}',
                            'storefront::product_card.sold': '{{ trans("storefront::product_card.sold") }}',
                            'storefront::product_card.years': '{{ trans("storefront::product_card.years") }}',
                            'storefront::product_card.months': '{{ trans("storefront::product_card.months") }}',
                            'storefront::product_card.weeks': '{{ trans("storefront::product_card.weeks") }}',
                            'storefront::product_card.days': '{{ trans("storefront::product_card.days") }}',
                            'storefront::product_card.hours': '{{ trans("storefront::product_card.hours") }}',
                            'storefront::product_card.minutes': '{{ trans("storefront::product_card.minutes") }}',
                            'storefront::product_card.seconds': '{{ trans("storefront::product_card.seconds") }}',
                    },
            };
        </script>

        {!! $schemaMarkup->toScript() !!}

        @stack('globals')

        @routes

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<style>
    .featured-category-name{
        font-size: 12px !important;
    }
    .swiper-slide p{
           font-size: 12px !important;  
    }
    </style>
    </head>

    <body
        class="page-template {{ is_rtl() ? 'rtl' : 'ltr' }}"
        data-theme-color="#{{ $themeColor->getHex() }}"
        style="--color-primary: #ffdd04;
        --color-primary-hover: #{{ $themeColor->darken(8) }};
        --color-primary-transparent: {{ color2rgba($themeColor, 0.8) }};
        --color-primary-transparent-lite: {{ color2rgba($themeColor, 0.3) }};"
        >


        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KL5LWDM"
                          height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        {{-- <div class="alert top-alert alert-dismissible fade show position-static m-0 px-3 py-2 text-light text-center border-0 rounded-0" role="alert">
        <a href="#" class="text-light col">COVID-19 UPDATES <small><i class="las la-angle-right rotate-180"></i></small></a>
            <a type="button" class="ml-auto" data-dismiss="alert">
            <i class="las la-times-circle h4 m-0"></i>
            </a>
        </div> --}}

            <div class="wrapper d-flex flex-column justify-content-between" id="app">
                <!--@include('public.layout.top_nav')--> 
                @include('public.layout.header')
                <!--@include('public.layout.navigation')--> 
                @include('public.layout.breadcrumb')

                @yield('content')

                @include('public.home.sections.subscribe')
                @include('public.layout.footer')

                <div class="overlay"></div>

                @include('public.layout.sidebar_menu')
                @include('public.layout.sidebar_cart')
                @include('public.layout.alert')
                @include('public.layout.newsletter_popup')
                @include('public.layout.cookie_bar')
            </div>

            @include('public.layout.signin_popups')

            <!-- Modal -->
            <div class="modal fade" id="payment-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Payment Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body px-2">
                    <iframe src="/nbk" title="Payment Iframe" id="payment-iframe" style="border:none;overflow:hidden;width:100%;min-height:370px;"></iframe>
                </div>
            </div>
        </div>
    </div>

    @stack('pre-scripts')

        <!-- <script src="{{ v(Theme::url('public/js/app.js')) }}"></script> -->

    <!-- custom js -->
    <script src="/custom-theme/js/main.js"></script>

    @stack('scripts')

    {!! setting('custom_footer_assets') !!}
</body>
<script>
            document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.categories-slider', {
            slidesPerView: 3.5,
                    spaceBetween: 4,
                    navigation: {
                    nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                    0: {
                    slidesPerView: 'auto',
                            spaceBetween: 0,
                    },
                            480: {
                            slidesPerView: 4.5,
                                    spaceBetween: 6,
                            },
                            768: {
                            slidesPerView: 6,
                                    spaceBetween: 8,
                            },
                            1024: {
                            slidesPerView: 8,
                                    spaceBetween: 10,
                            },
                            1280: {
                            slidesPerView: 10, // على الشاشات الكبيرة يظهر عدد أكبر
                                    spaceBetween: 12,
                            },
                            1300: {
                            slidesPerView: 10, // على الشاشات الكبيرة يظهر عدد أكبر
                                    spaceBetween: 12,
                            },
                            1600: {
                            slidesPerView: 15, // على الشاشات الكبيرة يظهر عدد أكبر
                                    spaceBetween: 15,
                            }
                    },
            });
            });
            
</script>
<style>
    
    .categories-section {
        position: relative; /* مهم جداً */
        margin-top: 30px; /* مسافة من فوق */
        padding: 0;
    }

    .categories-slider {
        margin-top: 0;
    }

    .categories-slider .swiper-wrapper {
        gap: 6px; /* أقل مسافة بين الصور */
        padding: 0;
        margin: 0;
    }

    .swiper-slide {
        background: transparent;
        box-shadow: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .category-img-wrapper {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #ddd;
        margin: 0;
    }

    .category-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    /* Category name */
    .swiper-slide p {
        margin: 4px 0 0 0;
        font-size: 13px;
        text-align: center;
        color: black;
        max-width: 80px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }


    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 13px;
    }
    .swiper-button-next,
    .swiper-button-prev {
        width: 30px;
        height: 30px;
        background-color: black;
        color:#ffdd04;
        border-radius: 50%;
        top: 50%; /* حطهم في النص */
        transform: translateY(-50%); /* علشان يتظبطوا تمام */
        z-index: 10;
    }

    .swiper-button-next {
        right: 5px;
    }

    .swiper-button-prev {
        left: 5px;
    }
    /* موبايل */
    @media (max-width: 768px) {
        .category-img-wrapper {
            width: 70px;
            height: 70px;
        }
        .swiper-button-next,
        .swiper-button-prev {
            display: none !important;
        }
        .swiper-slide p {
            font-size: 12px;
            max-width: 60px;
        }

        .swiper-button-next,
        .swiper-button-prev {
            width: 20px;
            height: 20px;
            color:#ffdd04;
        }
        .swiper-button-next {
            right: 5px;
        }

        .swiper-button-prev {
            left: 5px;
        }
        .swiper-button-next::after,
        .swiper-button-prev::after {
            font-size: 12px;
        }
    }
    .home-slider .slick-arrow.slick-next:before{
        color:black
    }
    .home-slider .slick-arrow.slick-prev:before{
        color:black
    }
    .swiper-wrapper {
        justify-content: center;
    }
@media (max-width: 768px) {
    .swiper-wrapper {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        justify-items: center;
    }

    .swiper-slide {
        width: 100% !important;
        height: auto;
        flex: none !important;
        padding: 0;
        margin: 0;
    }

    .swiper-button-next,
    .swiper-button-prev {
        display: none !important;
    }
}
</style>
</html>
