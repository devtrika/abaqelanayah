<div class="row">
    <div class="col-md-8">
        <?php echo e(Form::checkbox('knet_enabled', trans('setting::attributes.knet'), trans('setting::settings.form.knet'), $errors, $settings)); ?>

        <?php echo e(Form::text('translatable[knet_user]', trans('setting::attributes.translatable.knet_user'), $errors, $settings, ['required' => true])); ?>

        <?php echo e(Form::text('translatable[knet_pass]', trans('setting::attributes.translatable.knet_pass'), $errors, $settings, ['required' => true])); ?>

    </div>
</div>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Modules/Setting/Resources/views/admin/settings/tabs/knet.blade.php ENDPATH**/ ?>