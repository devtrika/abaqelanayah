

<?php $__env->startSection('title', setting('store_tagline')); ?>

<?php $__env->startSection('content'); ?>


<?php echo $__env->renderUnless(is_null($slider), 'public.home.sections.slider', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1])); ?>

<div class="categories-section">
    <div class="swiper categories-slider">
        <div class="swiper-wrapper">
            <?php
            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->whereNull('parent_id')->orderby('position')->get();
            ?>
            <?php $__currentLoopData = $categoriems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categorym): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="swiper-slide">
                <div class="category-img-wrapper">
                    <a href="<?php echo e(route('categories.products.index', ['category' => $categorym->slug])); ?>">
                        <img src="<?php echo e($categorym->logo->path); ?>" width="80" height="80" fetchpriority="high" alt="<?php echo e($categorym->name); ?>" />
                    </a>
                </div>
                <a href="<?php echo e(route('categories.products.index', ['category' => $categorym->slug])); ?>">
                    <p><?php echo e($categorym->name); ?></p>
                </a>
            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>




<?php if(setting('storefront_features_section_enabled')): ?>
<home-features :features="<?php echo e(json_encode($features)); ?>"></home-features>
<?php endif; ?>

<?php if(setting('storefront_featured_categories_section_enabled')): ?>
<featured-categories :data="<?php echo e(json_encode($featuredCategories)); ?>"></featured-categories>
<?php endif; ?>

<?php if(setting('storefront_three_column_full_width_banners_enabled')): ?>
<banner-three-column-full-width :data="<?php echo e(json_encode($threeColumnFullWidthBanners)); ?>"></banner-three-column-full-width>
<?php endif; ?>



<?php if(setting('storefront_top_brands_section_enabled') && $topBrands->isNotEmpty()): ?>
<top-brands :top-brands="<?php echo e(json_encode($topBrands)); ?>"></top-brands>
<?php endif; ?>

<?php if(setting('storefront_flash_sale_and_vertical_products_section_enabled')): ?>
<flash-sale-and-vertical-products :data="<?php echo e(json_encode($flashSaleAndVerticalProducts)); ?>"></flash-sale-and-vertical-products>
<?php endif; ?>

<?php if(setting('storefront_two_column_banners_enabled')): ?>
<banner-two-column :data="<?php echo e(json_encode($twoColumnBanners)); ?>"></banner-two-column>
<?php endif; ?>

<?php if(setting('storefront_product_grid_section_enabled')): ?>
<product-grid :data="<?php echo e(json_encode($productGrid)); ?>"></product-grid>
<?php endif; ?>

<?php if(setting('storefront_three_column_banners_enabled')): ?>
<banner-three-column :data="<?php echo e(json_encode($threeColumnBanners)); ?>"></banner-three-column>
<?php endif; ?>

<?php if(setting('storefront_product_tabs_2_section_enabled')): ?>
<product-tabs-two :data="<?php echo e(json_encode($tabProductsTwo)); ?>"></product-tabs-two>
<?php endif; ?>

<?php if(setting('storefront_one_column_banner_enabled')): ?>
<banner-one-column :banner="<?php echo e(json_encode($oneColumnBanner)); ?>"></banner-one-column>
<?php endif; ?> 

<!-- products dlider -->
<?php if(setting('storefront_product_tabs_1_section_enabled')): ?>
<div class="home-products section pb-5">
    <product-tabs-one :data="<?php echo e(json_encode($productTabsOne)); ?>"></product-tabs-one>
</div>
<?php endif; ?>
<!-- end products dlider -->


<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/home/index.blade.php ENDPATH**/ ?>