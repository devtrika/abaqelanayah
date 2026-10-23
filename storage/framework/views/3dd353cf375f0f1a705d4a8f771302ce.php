<div class="steps-wrap" v-if="cartIsNotEmpty">
    <div class="container">
        <ul class="list-inline step-tabs">
            <li class="step-tab <?php echo e(request()->routeIs('cart.index') ? 'active' : ''); ?>">
                <?php if(request()->routeIs('checkout.create')): ?>
                    <a href="<?php echo e(route('cart.index')); ?>" class="step-tab-link">
                        <span class="mr-3 step-number d-inline-flex align-items-center justify-content-center rounded-circle">1</span>
                        <span class="step-tab-text">
                            <?php echo e(trans('storefront::cart.shopping_cart')); ?>

                            
                        </span>
                    </a>
                <?php else: ?>
                    <span class="mr-3 step-number d-inline-flex align-items-center justify-content-center rounded-circle">1</span>
                    <span class="step-tab-text">
                        <?php echo e(trans('storefront::cart.shopping_cart')); ?>

                        
                    </span>
                <?php endif; ?>
            </li>

            <li class="step-tab <?php echo e(request()->routeIs('checkout.create') ? 'active' : ''); ?>">
                <?php if(request()->routeIs('cart.index') && Cart::hasAvailableShippingMethod()): ?>
                    <a href="<?php echo e(route('checkout.create')); ?>" class="step-tab-link">
                        <span class="mr-3 step-number d-inline-flex align-items-center justify-content-center rounded-circle">2</span>
                        <span class="step-tab-text">
                            <?php echo e(trans('storefront::cart.checkout')); ?>

                            
                        </span>
                    </a>
                <?php else: ?>
                    <span class="mr-3 step-number d-inline-flex align-items-center justify-content-center rounded-circle">2</span>
                    <span class="step-tab-text">
                        <?php echo e(trans('storefront::cart.checkout')); ?>

                        
                    </span>
                <?php endif; ?>
            </li>

            
        </ul>
    </div>
</div>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/cart/index/steps.blade.php ENDPATH**/ ?>