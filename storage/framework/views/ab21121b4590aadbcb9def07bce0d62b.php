

<?php $__env->startSection('filters'); ?>
    <?php echo $__env->make('report::admin.reports.filters.from', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('report::admin.reports.filters.to', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('report::admin.reports.filters.status', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('report::admin.reports.filters.group', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('report_result'); ?>
    <h3 class="tab-content-title"><?php echo e(trans('report::admin.filters.report_types.sales_report')); ?></h3>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><?php echo e(trans('report::admin.table.date')); ?></th>
                    <th><?php echo e(trans('report::admin.table.orders')); ?></th>
                    <th><?php echo e(trans('report::admin.table.products')); ?></th>
                    <th><?php echo e(trans('report::admin.table.subtotal')); ?></th>
                    <th><?php echo e(trans('report::admin.table.shipping')); ?></th>
                    <th><?php echo e(trans('report::admin.table.discount')); ?></th>
                    <th><?php echo e(trans('report::admin.table.tax')); ?></th>
                    <th><?php echo e(trans('report::admin.table.total')); ?></th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($data->start_date->toFormattedDateString()); ?> - <?php echo e($data->end_date->toFormattedDateString()); ?></td>
                        <td><?php echo e($data->total_orders); ?></td>
                        <td><?php echo e($data->total_products); ?></td>
                        <td><?php echo e($data->sub_total->format()); ?></td>
                        <td><?php echo e($data->shipping_cost->format()); ?></td>
                        <td><?php echo e($data->discount->format()); ?></td>
                        <td><?php echo e($data->tax->format()); ?></td>
                        <td><?php echo e($data->total->format()); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td class="empty" colspan="8"><?php echo e(trans('report::admin.no_data')); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pull-right">
            <?php echo $report->links(); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('report::admin.reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Report/Resources/views/admin/reports/sales_report/index.blade.php ENDPATH**/ ?>