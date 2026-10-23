

<?php $__env->startSection('title', trans('admin::dashboard.dashboard')); ?>

<?php $__env->startSection('content_header'); ?>
    <h2 class="pull-left"><?php echo e(trans('admin::dashboard.dashboard')); ?></h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid clearfix">
        <div class="row">
            <?php if ($currentUser->hasAccess('admin.orders.index')) : ?>
                <?php echo $__env->make('admin::dashboard.grids.total_sales', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('admin::dashboard.grids.total_orders', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>

            <?php if ($currentUser->hasAccess('admin.products.index')) : ?>
                <?php echo $__env->make('admin::dashboard.grids.total_products', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>

            <?php if ($currentUser->hasAccess('admin.users.index')) : ?>
                <?php echo $__env->make('admin::dashboard.grids.total_customers', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <?php if ($currentUser->hasAccess('admin.orders.index')) : ?>
                <?php echo $__env->make('admin::dashboard.panels.sales_analytics', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>

            <?php if ($currentUser->hasAccess('admin.orders.index')) : ?>
                <?php echo $__env->make('admin::dashboard.panels.latest_orders', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </div>

        <div class="col-md-5">
            <?php echo $__env->make('admin::dashboard.panels.latest_search_terms', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php if ($currentUser->hasAccess('admin.reviews.index')) : ?>
                <?php echo $__env->make('admin::dashboard.panels.latest_reviews', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Admin/Resources/views/dashboard/index.blade.php ENDPATH**/ ?>