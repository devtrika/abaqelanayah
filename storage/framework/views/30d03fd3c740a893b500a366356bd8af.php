<footer class="footer-wrap">
    <div class="container">
        <div class="footer">
            <div class="footer-top">
                <div class="row">
                    <div class="col-lg-5 col-md-8">
                        <div class="contact-us">
                            <h4 class="title"><?php echo e(trans('storefront::layout.contact_us')); ?></h4>

                            <ul class="list-inline contact-info">
                                <?php if(setting('store_phone')): ?>
                                <li>
                                    <i class="las la-phone"></i>
                                    <span><?php echo e(setting('store_phone')); ?></span>
                                </li>
                                <?php endif; ?>

                                <?php if(setting('store_email')): ?>
                                <li>
                                    <i class="las la-envelope"></i>
                                    <span><?php echo e(setting('store_email')); ?></span>
                                </li>
                                <?php endif; ?>

                                <?php if(setting('storefront_address')): ?>
                                <li>
                                    <i class="las la-map"></i>
                                    <span><?php echo e(setting('storefront_address')); ?></span>
                                </li>
                                <?php endif; ?>
                            </ul>

                            <?php if(social_links()->isNotEmpty()): ?>
                            <ul class="list-inline social-links mt-4">
                                <?php $__currentLoopData = social_links(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon => $socialLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li style='display: inline-block;
    width: 30px; /* القيمة التقريبية لحجم الأيقونة */
    height: 30px;'>
                                    <a href="<?php echo e($socialLink); ?>">
                                        <i class="<?php echo e($icon); ?>"></i>
                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-5">
                        <div class="footer-links">
                            <h4 class="title"><?php echo e(trans('storefront::layout.my_account')); ?></h4>

                            <ul class="list-inline">
                                <li>
                                    <a href="<?php echo e(route('account.dashboard.index')); ?>">
                                        <?php echo e(trans('storefront::account.pages.dashboard')); ?>

                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo e(route('account.orders.index')); ?>">
                                        <?php echo e(trans('storefront::account.pages.my_orders')); ?>

                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo e(route('account.reviews.index')); ?>">
                                        <?php echo e(trans('storefront::account.pages.my_reviews')); ?>

                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo e(route('account.profile.edit')); ?>">
                                        <?php echo e(trans('storefront::account.pages.my_profile')); ?>

                                    </a>
                                </li>

                                <?php if(auth()->guard()->check()): ?>
                                <li>
                                    <a href="<?php echo e(route('logout')); ?>">
                                        <?php echo e(trans('storefront::account.pages.logout')); ?>

                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <?php if($footerMenuOne->isNotEmpty()): ?>
                    <div class="col-lg-3 col-md-5">
                        <div class="footer-links">
                            <h4 class="title"><?php echo e(setting('storefront_footer_menu_one_title')); ?></h4>

                            <ul class="list-inline">
                                <?php $__currentLoopData = $footerMenuOne; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e($menuItem->url()); ?>" target="<?php echo e($menuItem->target); ?>">
                                        <?php echo e($menuItem->name); ?>

                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($footerMenuTwo->isNotEmpty()): ?>
                    <div class="col-lg-7 col-md-5">
                        <div class="footer-links">
                            <h4 class="title"><?php echo e(setting('storefront_footer_menu_two_title')); ?></h4>

                            <ul class="list-inline row">
                                <?php $__currentLoopData = $footerMenuTwo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="col-sm-9">
                                    <a href="<?php echo e($menuItem->url()); ?>" target="<?php echo e($menuItem->target); ?>">
                                        <?php echo e($menuItem->name); ?>

                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>

                    
        </div>
    </div>

    <div class="footer-bottom py-0">
        

<?php
$lang = Config::get('app.locale');
?>
<div class="row align-items-center">
    <div class="col-md-6 my-3">
        <div class="d-flex align-items-center justify-content-center justify-content-md-start">
<!--                            <span class="text-white mr-2">
               
                 <?php echo e(trans('poweredByRights')); ?> 
            </span>-->
<!--            <div class="logo-image">
                <img src="/custom-theme/images/sharing-group-logo.png" alt="log image" class="mw-100">
            </div>-->
        </div>
    </div>
    <div class="col-md-6 my-3 order-3 order-md-2 text-center text-white">
        <p class="m-0">
            <?php echo e(trans('storefront::index.allrights')); ?>

        </p>
    </div>
    <div class="col-md-6 my-3  order-2 order-md-3">
        <ul class="nav justify-content-center justify-content-md-end">

            <?php $pages = Modules\Page\Entities\Page::whereNull('is_up')->orWhere('is_up', '0')->get(); ?>
            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="nav-item"><a href="/<?php echo e($page['slug']); ?>" class="nav-link text-light"><?php echo e(optional($page->translate($lang))->name ?? $page->name); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item"><a href="<?php echo e(route('contact.create')); ?>"  class="nav-link text-light" ><?php echo e(trans('storefront::contact.contact')); ?> </a></li>

        </ul>
    </div>
</div>
</div>
</div>
</div>

</footer>

    <style>
        .vald_txt {
    color: #F22613 !important;
    border-color: #F22613 !important;
}
    </style>
  <?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/layout/footer.blade.php ENDPATH**/ ?>