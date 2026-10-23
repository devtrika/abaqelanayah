

<?php $__env->startSection('title', trans('storefront::cart.cart')); ?>

<?php $__env->startSection('content'); ?>
    <cart-index inline-template v-cloak>
        <div class="pb-5">
            <section class="shopping-cart-wrap">
                <div class="container">
                    <?php echo $__env->make('public.cart.index.steps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="shopping-cart">
                        <div class="shopping-cart-inner" v-if="cartIsNotEmpty">
                            <?php echo $__env->make('public.cart.index.cart_items', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            
                        </div>

                        <?php echo $__env->make('public.cart.index.order_summary', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <?php echo $__env->make('public.cart.index.empty_cart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </section>

            <landscape-products
                title="<?php echo e(trans('storefront::product.you_might_also_like')); ?>"
                v-if="hasAnyCrossSellProduct"
                :products="crossSellProducts"
            >
            </landscape-products>
        </div>
    </cart-index>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/cart/index.blade.php ENDPATH**/ ?>