

<?php $__env->startComponent('admin::components.page.header'); ?>
<?php $__env->slot('title', trans('admin::resource.show', ['resource' => trans('order::orders.order')])); ?>

<li><a href="<?php echo e(route('admin.orders.index')); ?>"><?php echo e(trans('order::orders.orders')); ?></a></li>
<li class="active"><?php echo e(trans('admin::resource.show', ['resource' => trans('order::orders.order')])); ?></li>
<?php echo $__env->renderComponent(); ?>

<?php $__env->startSection('content'); ?>
<div class="order-wrapper">
    <?php echo $__env->make('order::admin.orders.partials.order_and_account_information', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('order::admin.orders.partials.address_information', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php

    use Modules\Support\Money;

$status = \Modules\Brand\Entities\Status::where('prod_id', $order['id'])->orderby('id', 'DESC')->get();
    $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() / 1.15);
    $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() - ($order->sub_total->amount() / 1.15) );
    ?>
    <?php if(count($status)>0): ?>
    <table class="table">
        <thead>
        <th>user</th>
        <th><?php echo e(trans('order::orders.order_status')); ?></th>
        <th>Date</th>

        </thead>
        <tbody>


            <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
<?php $us = \Modules\User\Entities\User::where('id', $statu['user'])->first(); ?>
                <td><?php echo e($us['first_name'] .' ' .$us['last_name']); ?></td> 
                <td><?php echo e(trans("order::statuses.".$statu->status)); ?></td> 
                <td><?php echo e($statu['created_at']); ?></td>

            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php endif; ?>
    <?php echo $__env->make('order::admin.orders.partials.items_ordered', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('order::admin.orders.partials.order_totals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Order/Resources/views/admin/orders/show.blade.php ENDPATH**/ ?>