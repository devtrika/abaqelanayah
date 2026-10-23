<!DOCTYPE html>
<html lang="<?php echo e(locale()); ?>">
    <head>
        <base href="<?php echo e(config('app.url')); ?>">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

        <title>
            <?php if (! empty(trim($__env->yieldContent('title')))): ?>
            <?php echo $__env->yieldContent('title'); ?> - <?php echo e(setting('store_name')); ?>

            <?php else: ?>
            <?php echo e(setting('store_name')); ?>

            <?php endif; ?>
        </title>
        
        <?php echo $__env->yieldPushContent('meta'); ?>

        <?php if(is_rtl()): ?>
        <link rel="preload" href="<?php echo e(v(Theme::url('public/css/app.rtl.css'))); ?>"as="style" onload="this.onload=null;this.rel='stylesheet'">
       <noscript> <link rel="stylesheet" href="<?php echo e(v(Theme::url('public/css/app.rtl.css'))); ?>"></noscript>
        <?php else: ?>
        <link rel="preload" href="<?php echo e(v(Theme::url('public/css/app.css'))); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
       <noscript> <link rel="stylesheet" href="<?php echo e(v(Theme::url('public/css/app.css'))); ?>"></noscript>
        <?php endif; ?>

        <link rel="shortcut icon" href="<?php echo e($favicon); ?>" type="image/x-icon">
    <!--<link rel="preload" href="/tajawal-v15-arabic-regular.woff2" as="font" type="font/woff2" crossorigin>-->
        <link rel="preload" href="/custom-theme/css/main.css" as="style">
        <link rel="stylesheet" href="/custom-theme/css/main.css">
        <link rel="preload" href="/swiper.css" as="style">
        <link rel="stylesheet" href="/swiper.css">

        <?php echo $__env->yieldPushContent('styles'); ?>

        <?php echo setting('custom_header_assets'); ?>

        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">

        <script>
            window.FleetCart = {
                baseUrl: '<?php echo e(config("app.url")); ?>',
                rtl: <?php echo e(is_rtl() ? 'true' : 'false'); ?>,
                storeName: '<?php echo e(setting("store_name")); ?>',
                storeLogo: '<?php echo e($logo); ?>',
                loggedIn: <?php echo e(auth()->check() ? 'true' : 'false'); ?>,
                isAuthUser: <?php echo e(auth()->check() ? 'true' : 'false'); ?>,
                csrfToken: '<?php echo e(csrf_token()); ?>',
                stripePublishableKey: '<?php echo e(setting("stripe_publishable_key")); ?>',
                razorpayKeyId: '<?php echo e(setting("razorpay_key_id")); ?>',
                cart: <?php echo $cart; ?>,
                wishlist: <?php echo $wishlist; ?>,
                compareList: <?php echo $compareList; ?>,
                langs: {
                    'storefront::layout.next': '<?php echo e(trans("storefront::layout.next")); ?>',
                    'storefront::layout.prev': '<?php echo e(trans("storefront::layout.prev")); ?>',
                    'storefront::layout.search_for_products': '<?php echo e(trans("storefront::layout.search_for_products")); ?>',
                    'storefront::layout.all_categories': '<?php echo e(trans("storefront::layout.all_categories")); ?>',
                    'storefront::layout.most_searched': '<?php echo e(trans("storefront::layout.most_searched")); ?>',
                    'storefront::layout.category_suggestions': '<?php echo e(trans("storefront::layout.category_suggestions")); ?>',
                    'storefront::layout.product_suggestions': '<?php echo e(trans("storefront::layout.product_suggestions")); ?>',
                    'storefront::layout.more_results': '<?php echo e(trans("storefront::layout.more_results")); ?>',
                    'storefront::product_card.out_of_stock': '<?php echo e(trans("storefront::product_card.out_of_stock")); ?>',
                    'storefront::product_card.has_offer': '<?php echo e(trans("storefront::product_card.has_offer")); ?>',
                    'storefront::product_card.new': '<?php echo e(trans("storefront::product_card.new")); ?>',
                    'storefront::product_card.add_to_cart': '<?php echo e(trans("storefront::product_card.add_to_cart")); ?>',
                    'storefront::product_card.view_options': '<?php echo e(trans("storefront::product_card.view_options")); ?>',
                    'storefront::product_card.compare': '<?php echo e(trans("storefront::product_card.compare")); ?>',
                    'storefront::product_card.wishlist': '<?php echo e(trans("storefront::product_card.wishlist")); ?>',
                    'storefront::product_card.available': '<?php echo e(trans("storefront::product_card.available")); ?>',
                    'storefront::product_card.sold': '<?php echo e(trans("storefront::product_card.sold")); ?>',
                    'storefront::product_card.years': '<?php echo e(trans("storefront::product_card.years")); ?>',
                    'storefront::product_card.months': '<?php echo e(trans("storefront::product_card.months")); ?>',
                    'storefront::product_card.weeks': '<?php echo e(trans("storefront::product_card.weeks")); ?>',
                    'storefront::product_card.days': '<?php echo e(trans("storefront::product_card.days")); ?>',
                    'storefront::product_card.hours': '<?php echo e(trans("storefront::product_card.hours")); ?>',
                    'storefront::product_card.minutes': '<?php echo e(trans("storefront::product_card.minutes")); ?>',
                    'storefront::product_card.seconds': '<?php echo e(trans("storefront::product_card.seconds")); ?>',
                },
            };
        </script>

        <?php echo $schemaMarkup->toScript(); ?>

        <?php echo $__env->yieldPushContent('globals'); ?>
        <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-M593FDGV"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'GTM-M593FDGV');
</script>
    </head>

    <body class="page-template <?php echo e(is_rtl() ? 'rtl' : 'ltr'); ?>"
          data-theme-color="#<?php echo e($themeColor->getHex()); ?>"
          style="--color-primary: #ffdd04;
          --color-primary-hover: #<?php echo e($themeColor->darken(8)); ?>;
          --color-primary-transparent: <?php echo e(color2rgba($themeColor, 0.8)); ?>;
          --color-primary-transparent-lite: <?php echo e(color2rgba($themeColor, 0.3)); ?>;">
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M593FDGV"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
        <div class="wrapper d-flex flex-column justify-content-between" id="app">
            <?php echo $__env->make('public.layout.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('content'); ?>
            <?php echo $__env->make('public.home.sections.subscribe', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="overlay"></div>
            <?php echo $__env->make('public.layout.sidebar_menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.sidebar_cart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.newsletter_popup', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('public.layout.cookie_bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <?php echo $__env->yieldPushContent('pre-scripts'); ?>
        <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js" defer></script>
        <script src="/custom-theme/js/main.js" defer></script>

        <?php echo $__env->yieldPushContent('scripts'); ?>
        <?php echo setting('custom_footer_assets'); ?>


        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.categories-slider', {
                        slidesPerView: 3.5,
                        spaceBetween: 4,
                        lazy: true,
                        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        breakpoints: {
                            0: { slidesPerView: 'auto', spaceBetween: 0 },
                            480: { slidesPerView: 4.5, spaceBetween: 6 },
                            768: { slidesPerView: 6, spaceBetween: 8 },
                            1024: { slidesPerView: 8, spaceBetween: 10 },
                            1280: { slidesPerView: 10, spaceBetween: 12 },
                            1600: { slidesPerView: 15, spaceBetween: 15 }
                        }
                    });
                }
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
            /*background-color: #fcf594;*/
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
.product-card img {
    width: 100%;
    height: auto;
    aspect-ratio: 1 / 1; /* بيحجز مكان مربع للصورة فوراً */
    /*background: #f7f7f7;  لون خفيف يظهر مكان الصورة وهي بتتحمل */
}
/* حجز مكان الصورة المربع قبل ما تتحمل */
.product-card .product-image img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 1 / 1 !important; /* ده بيخلي المتصفح يحجز مربع 183x183 فوراً */
    object-fit: contain;
/*    background-color: #f8f9fa;  لون خلفية خفيف يظهر مكان الصورة وهي بتتحمل */
    display: block;
}

/* حل مشكلة تهنيج الـ Slick Slider */
.slick-track {
    display: flex !important;
    align-items: stretch;
}
.slick-slide {
    height: auto !important;
}
.slick-slide {
    visibility: visible !important; /* اجبر السلايدات تكون معرفة للمتصفح */
}
.slick-cloned {
    pointer-events: none; /* عشان السلايدات المكررة ماتعملش تشتيت */
}img[loading="lazy"] {
    display: block;
    /*aspect-ratio: 1 / 1;*/ 
}
</style>
</html><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/layout.blade.php ENDPATH**/ ?>