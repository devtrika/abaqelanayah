

<?php $__env->startComponent('admin::components.page.header'); ?>
<?php $__env->slot('title', trans('product::products.products')); ?>
<li class="active"><?php echo e(trans('product::products.products')); ?></li>
<?php echo $__env->renderComponent(); ?>

<?php $__env->startComponent('admin::components.page.index_table'); ?>
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border">
            <div class="card-body">
                <h5 class="card-title"><?php echo e(__('رفع وتعديل المنتجات  (Bulk Create)')); ?></h5>
                <form id="create-form" action="/<?php echo e(locale()); ?>/importbulkproducts" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <input type="file" name="importproducts" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <?php echo e(__('رفع المنتجات')); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>

    
</div>

<?php $__env->slot('buttons', ['create']); ?>
<?php $__env->slot('resource', 'products'); ?>
<?php $__env->slot('name', trans('product::products.product')); ?>

<?php $__env->slot('thead'); ?>
<?php echo $__env->make('product::admin.products.partials.thead', ['name' => 'products-index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->endSlot(); ?>
<?php echo $__env->renderComponent(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // تأكيد قبل رفع المنتجات
    document.getElementById('create-form').addEventListener('submit', function (e) {
        if (!confirm('هل أنت متأكد أنك تريد رفع وتعديل المنتجات؟ .')) {
            e.preventDefault();
        }
    });

   

    new DataTable('#products-table .table', {
        columns: [
            {data: 'checkbox', orderable: false, searchable: false, width: '3%'},
            {data: 'thumbnail', orderable: false, searchable: false, width: '10%'},
            {data: 'name', name: 'translations.name', orderable: false, defaultContent: ''},
            {data: 'price', searchable: false},
            {data: 'sku', searchable: true},
            {data: 'serialnumber', searchable: true},
            {data: 'status', name: 'is_active', searchable: false},
            {data: 'created', name: 'created_at'},
        ],
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Product/Resources/views/admin/products/index.blade.php ENDPATH**/ ?>