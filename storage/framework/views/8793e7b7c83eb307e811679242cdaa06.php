<div class="box-body index-table" id="media-table">
    <?php $__env->startComponent('admin::components.table'); ?>
        <?php $__env->slot('thead'); ?>
            <tr>
                <?php echo $__env->make('admin::partials.table.select_all', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <th><?php echo e(trans('media::media.table.thumbnail')); ?></th>
                <th><?php echo e(trans('media::media.table.filename')); ?></th>
                <th data-sort><?php echo e(trans('admin::admin.table.created')); ?></th>

                <?php if (! (request()->routeIs('admin.media.index'))): ?>
                    <th class="min-tablet"></th>
                <?php endif; ?>
            </tr>
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>
</div>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Media/Resources/views/admin/media/partials/table.blade.php ENDPATH**/ ?>