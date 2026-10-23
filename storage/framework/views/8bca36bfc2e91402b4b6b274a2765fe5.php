<?php echo e(Form::text('name', trans('product::attributes.name'), $errors, $product, ['labelCol' => 2, 'required' => true])); ?>

<?php echo e(Form::wysiwyg('description', trans('product::attributes.description'), $errors, $product, ['labelCol' => 2, 'required' => true])); ?>

<?php echo e(Form::text('model', trans('admin::dashboard.model'), $errors, $product, ['labelCol' => 2])); ?>

<?php echo e(Form::text('serialnumber', trans('admin::dashboard.serialnumber'), $errors, $product, ['labelCol' => 2])); ?>

<?php $lang = Config::get('app.locale'); ?>
<div class="row">
    <div class="col-md-8">
        <!--        <?php echo e(Form::checkbox('is_bundle', trans('admin::admin.table.is_bundle'), trans('attribute::admin.table.yes'), $errors, $product,[ 'onchange' => 'changebundle()'])); ?>

                <div id='div_inmain' style="display: none">
                    <?php echo e(Form::checkbox('inmain', trans('admin::admin.table.inmain'), trans('attribute::admin.table.yes'), $errors, $product)); ?>

                    <?php echo e(Form::number('orderlist', trans('product::attributes.orderlist'), $errors, $product, ['min' => 0])); ?>

                </div>-->
        <!--        <div id='div_notinmain' >
                </div>-->
        <!--<?php echo e(Form::checkbox('compare', trans('storefront::product.compare'), trans('attribute::admin.table.yes'),$errors, $product)); ?>-->
        <!--<?php echo e(Form::checkbox('banner', trans('storefront::product.banner'), trans('attribute::admin.table.yes'),$errors, $product)); ?>-->
        <?php echo e(Form::select('brand_id', trans('product::attributes.brand_id'), $errors, $brands, $product)); ?>

        <?php echo e(Form::select('categories', trans('product::attributes.categories'), $errors, $categories, $product, ['class' => 'selectize prevent-creation', 'multiple' => true])); ?>

        <?php echo e(Form::select('tax_class_id', trans('product::attributes.tax_class_id'), $errors, $taxClasses, $product)); ?>

        <?php echo e(Form::select('tags', trans('product::attributes.tags'), $errors, $tags, $product, ['class' => 'selectize prevent-creation', 'multiple' => true])); ?>

        <?php echo e(Form::checkbox('is_active', trans('product::attributes.is_active'), trans('product::products.form.enable_the_product'), $errors, $product)); ?>

    </div>

</div>



<?php $__env->startPush('scripts'); ?>

<?php $__env->stopPush(); ?>

<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Product/Resources/views/admin/products/tabs/general.blade.php ENDPATH**/ ?>