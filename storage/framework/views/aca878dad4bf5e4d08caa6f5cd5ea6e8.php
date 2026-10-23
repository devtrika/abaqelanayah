<!-- <ul class="list-inline sidebar-menu">
    <?php $__currentLoopData = $menu->menus(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="<?php echo e($menu->hasSubMenus() ? 'dropdown multi-level' : ''); ?>">
            <a href="<?php echo e($menu->url()); ?>" class="menu-item" target="<?php echo e($menu->target()); ?>">
                <?php if($type === 'category_menu' && $menu->hasIcon()): ?>
                    <span class="menu-item-icon">
                        <i class="<?php echo e($menu->icon()); ?>"></i>
                    </span>
                <?php endif; ?>

                <?php echo e($menu->name()); ?>

            </a>

            <?php if($menu->hasSubMenus()): ?>
                <?php echo $__env->make('public.layout.sidebar_menu.dropdown', ['subMenus' => $menu->subMenus()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($type === 'category_menu'): ?>
        <li class="more-categories">
            <a href="<?php echo e(route('categories.index')); ?>" class="menu-item">
                <span class="menu-item-icon">
                    <i class="las la-plus-square"></i>
                </span>

                <?php echo e(trans('storefront::layout.all_categories')); ?>

            </a>
        </li>
    <?php endif; ?>
</ul> -->
<?php
    $lang = Config::get('app.locale');
    ?>
<ul class="list-inline sidebar-menu">
    

    <?php if(is_multilingual()): ?>
    <li class=" multi-level">

            <?php $__currentLoopData = supported_locales(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($locale != $lang): ?>    <a  href="<?php echo e(localized_url($locale)); ?>"><?php echo e($language['name']); ?></a><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<!--        <ul class="list-inline">
            <?php $__currentLoopData = supported_locales(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a   href="<?php echo e(localized_url($locale)); ?>"><?php echo e($language['name']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>-->
    </li>
    <?php endif; ?>


                                    <li class="menu-item"><a href="<?php echo e(route('home')); ?>" class="menu-item <?php if(Request::is('/')||Request::is($lang)||Request::is('home')): ?>active <?php endif; ?>"> <?php echo e($lang=='en'  ? 'Home':'الرئيسية'); ?></a></li>

                                    <li class="dropdown multi-level">
                                        <a href="/products" class="menu-item">
                                            <?php echo e($lang=='en'  ? 'Products':'المنتجات'); ?>

                                        </a>

                                        <ul class="list-inline">
                                            <?php $categories = Modules\Category\Entities\Category::where('is_active', '1')->whereNull('parent_id')->get() ?>

                                            <li><a href="/products"><?php echo e($lang=='en' ? 'All Products' : 'جميع المنتجات'); ?></a></li>

                                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><a href="<?php echo e(route('categories.products.index', ['category' => $category->slug])); ?>"><?php echo e($category->name); ?></a></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </li>

                                    <li class="menu-item"><a href="<?php echo e(route('compare.index')); ?>" class="menu-item <?php if(Request::is($lang.'/compare')||Request::is($lang.'/compare/*')): ?>active <?php endif; ?>"><?php echo e(trans('storefront::layout.compare')); ?> (<span v-text="compareListCount"></span>)</a></li>

                                    <?php $pages = Modules\Page\Entities\Page::where('is_up', '1')->get(); ?>
                                    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="menu-item"><a href="/<?php echo e($page['slug']); ?>" class="menu-item"><?php echo e($page->translate($lang)['name']); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <li class="menu-item"><a href="<?php echo e(route('contact.create')); ?>" class="menu-item  <?php if(Request::is($lang.'/contact')||Request::is($lang.'/contact/*')): ?>active <?php endif; ?>"><?php echo e(trans('storefront::contact.contact')); ?> </a></li>

                                <?php if(auth()->guard()->check()): ?>
                                

                                        <li class="dropdown multi-level">
                                            <a href="#" class="menu-item">
                                                <span class="menu-item-icon">
                                                    <i class="las la-user h4 m-0"></i>
                                                </span>
                                                <?php echo e(trans('storefront::layout.account')); ?>

                                            </a>

                                            <ul class="list-inline">
                                                <li><a href="<?php echo e(route('account.dashboard.index')); ?>"><?php echo e(trans('storefront::account.pages.my_profile')); ?></a></li>
                                                <li><a href="<?php echo e(route('account.orders.index')); ?>"><?php echo e(trans('storefront::account.pages.my_orders')); ?></a></li>
                                                <li><a href="<?php echo e(route('account.wishlist.index')); ?>"><?php echo e(trans('storefront::account.pages.my_wishlist')); ?> (<span v-text="wishlistCount"></span>)</a></li>
                                                <li><a href="<?php echo e(route('logout')); ?>"><?php echo e(trans('storefront::account.pages.logout')); ?></a></li>
                                            </ul>
                                        </li>

                                        <?php else: ?>
                                        <li class="menu-item">
                                            <a href="<?php echo e(route('login')); ?>" class="menu-item d-flex align-items-center">
                                                <span class="las la-user h4 m-0 mr-1"></span>
                                                <span><?php echo e(trans('storefront::layout.login')); ?></span>
                                            </a>
                                        </li>
                                        <?php endif; ?>
</ul>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/layout/sidebar_menu/menu.blade.php ENDPATH**/ ?>