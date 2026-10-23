<tr>
    <?php echo $__env->make('admin::partials.table.select_all', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <th><?php echo e(trans('product::products.table.thumbnail')); ?></th>
    <th><?php echo e(trans('product::products.table.name')); ?></th>
    <th><?php echo e(trans('product::products.table.price')); ?></th>
    <th><?php echo e(trans('product::attributes.sku')); ?></th>
    <th><?php echo e(trans('admin::dashboard.serialnumber')); ?></th>
    <th><?php echo e(trans('admin::admin.table.status')); ?></th>
    <th data-sort><?php echo e(trans('admin::admin.table.created')); ?></th>
</tr>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Product/Resources/views/admin/products/partials/thead.blade.php ENDPATH**/ ?>