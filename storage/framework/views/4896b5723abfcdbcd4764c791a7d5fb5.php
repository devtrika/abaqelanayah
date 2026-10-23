<header class="header-wrap" >
    <?php
    $lang = Config::get('app.locale');
    ?>
    <div class="header-wrap-inner py-0" >
        <div class="container">
            <div class="row flex-nowrap justify-content-between position-relative">
                <div class="header-column-left">
                    <div class="sidebar-menu-icon-wrap">
                        <div class="sidebar-menu-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                    <a href="<?php echo e(route('home')); ?>" class="header-logo">
                        <?php if(is_null($logo)): ?>
                        <!-- <h3><?php echo e(setting('store_name')); ?></h3> -->
                        <img src="/custom-theme/images/logo.svg" alt="logo">
                        <?php else: ?>
                        <img src="<?php echo e($logo); ?>" fetchpriority="high" 
     width="140" 
     height="105" alt="logo">
                        <?php endif; ?>
                    </a>
                </div>

                <div class="header-column-right d-flex px-0">
                    <nav class="navbar navbar-expand-sm pr-0 py-0 d-none d-lg-block">
                        <ul class="navbar-nav mega-menu horizontal-megamenu h-100 align-items-center">
                            <li class="nav-item"><a href="<?php echo e(route('home')); ?>" class="nav-link p-2 menu-item <?php if(Request::is('/')||Request::is($lang)||Request::is('home')): ?>active <?php endif; ?>"> <?php echo e($lang=='en'  ? 'Home':'الرئيسية'); ?></a></li>
                            <li class="nav-item dropdown">
                                <a href="/products" class="nav-link p-2 menu-item d-flex align-items-center dropdown-toggle" >
                                    <span><?php echo e($lang=='en'  ? 'Products':'المنتجات'); ?></span>
                                </a>


                            </li>

                            <?php $pages = Modules\Page\Entities\Page::where('is_up', '1')->get(); ?>
                            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item"><a href="/<?php echo e($page['slug']); ?>" class="nav-link p-2 menu-item"><?php echo e($page->translate($lang)['name']); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if(is_multilingual()): ?>
                            <li class="nav-item ">

                                <?php $__currentLoopData = supported_locales(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($locale != $lang): ?>    <a class="nav-link p-2 menu-item" href="<?php echo e(localized_url($locale)); ?>"><?php echo e($language['name']); ?></a><?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </li>
                            <?php endif; ?>


                            <?php if(auth()->guard()->check()): ?>
                            

                            <li class="nav-item dropdown">
                                <a href="<?php echo e(route('account.dashboard.index')); ?>" class="nav-link p-2 menu-item d-flex align-items-center border-left dropdown-toggle">
                                    <span class="las la-user h4 m-0 mr-1"></span>
                                    <span><?php echo e(trans('storefront::layout.account')); ?>

                                        
                                    </span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e(route('account.dashboard.index')); ?>"><?php echo e(trans('storefront::account.pages.my_profile')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('account.orders.index')); ?>"><?php echo e(trans('storefront::account.pages.my_orders')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('account.wishlist.index')); ?>"><?php echo e(trans('storefront::account.pages.my_wishlist')); ?> (<span v-text="wishlistCount"></span>)</a>
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"><?php echo e(trans('storefront::account.pages.logout')); ?></a>
                                </div>
                            </li>

                            <?php else: ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('login')); ?>" class="nav-link p-2 menu-item d-flex align-items-center border-left">
                                    <span class="las la-user h4 m-0 mr-1"></span>
                                    <span><?php echo e(trans('storefront::layout.login')); ?></span> 
                                </a>
                            </li>
                            <?php endif; ?>

                        </ul>
                    </nav>

<!--                    <a href="<?php echo e(route('account.wishlist.index')); ?>" class="header-wishlist">
                        <div class="icon-wrap">
                            <i class="lar la-heart"></i>
                            <div class="count" v-text="wishlistCount"></div>
                        </div>

                        <span><?php echo e(trans('storefront::layout.favorites')); ?></span>
                    </a> -->

                    <div class="header-icon">
                        <header-search
                            :categories="<?php echo e($categories); ?>"
                            :most-searched-keywords="<?php echo e($mostSearchedKeywords); ?>"
                            initial-query="<?php echo e(request('query')); ?>"
                            initial-category="<?php echo e(request('category')); ?>"
                            >
                        </header-search>
                    </div>

                    <div class="header-cart header-icon m-0 px-2">
                        <div class="icon-wrap">
                            <i class="las la-shopping-cart"></i>
                            <div class="count" v-text="cart.quantity"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/layout/header.blade.php ENDPATH**/ ?>