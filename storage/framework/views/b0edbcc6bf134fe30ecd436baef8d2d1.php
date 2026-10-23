

<?php $__env->startSection('title', trans('user::auth.reset_password')); ?>

<?php $__env->startSection('content'); ?>
    <section class="form-wrap register-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner card py-4">
                <h2 class="text-left mb-3"><?php echo e(trans('user::auth.reset_password')); ?></h2>
                <p class="text-muted mb-4"><?php echo e(trans('user::auth.enter_email')); ?></p>

                <form method="POST" action="<?php echo e(route('reset.post')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group floating-input mt-3">
                        <input type="text" name="email" value="<?php echo e(old('email')); ?>" id="email" class="form-control" autofocus>
                        <label for="email"><?php echo e(trans('user::attributes.users.email')); ?><span>*</span></label>

                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="error-message"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-outline-black rounded px-5 btn-reset-password" data-loading>
                            <?php echo e(trans('user::auth.submit')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/auth/reset/begin.blade.php ENDPATH**/ ?>