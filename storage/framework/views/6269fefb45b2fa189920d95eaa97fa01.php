

<?php $__env->startSection('title', trans('user::auth.registerasbrands')); ?>

<?php $__env->startSection('content'); ?>
<section class="flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
    <div class="container">
        <div class="card col-md-13 col-lg-9 mx-auto py-3">
            <h3 class="text-left"><?php echo e(trans('user::auth.registerasbrands')); ?></h3>

            <form class="validated-form mt-4 validated-form" method="POST" id='registerpartner'  action="<?php echo e(route('addnewpartner')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group floating-input">
                    <input type="text" name="name" id="name" class="form-control">
                    <label for="partner-name"><?php echo e(trans('user::auth.brandname')); ?><span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="number" min="1" name="students_number" id="students_number" class="form-control">
                    <label for="students-number"><?php echo e(trans('user::auth.brandstudentnumber')); ?><span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="text" name="devices_number" id="devices_number" class="form-control">
                    <label for="devices-number"><?php echo e(trans('user::auth.devicesnumber')); ?><span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="email" name="email" id="email" class="form-control">
                    <label for="partner-email"><?php echo e(trans('user::auth.brandemall')); ?><span>*</span></label>
                </div>

                <div class="row">
<!--                    <div class="col-sm-9">
                        <div class="form-group floating-input">
                            <select name="country" id="country" class="form-control custom-select">
                                <option value="1">one</option>
                                <option value="2">two</option>
                            </select>
                            <label for="country">الدولة<span>*</span></label>
                        </div>
                    </div>-->

                    <div class="col-sm-18">
                        <div class="form-group floating-input">
                          <select onchange="changecity()" name="city" id="city"   class="form-control custom-select">
                                <?php
                                $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                                ?>
                              <option value=""><?php echo e(trans('checkout::attributes.billing.city')); ?></option>
                                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option   value="<?php echo e($city['id']); ?>"><?php echo e($city['name']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <label for="city">
                                <?php echo e(trans('checkout::attributes.city')); ?>  <span>*</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group floating-input">
                    <textarea name="more_details" id="more-details" class="form-control"></textarea>
                    <label for="more-details"><?php echo e(trans('user::auth.othernotes')); ?></label>
                </div>


                <div class="mt-1 d-flex justify-content-center">
                    <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-black rounded col col-sm-7 m-1">
                        <?php echo e(trans('user::auth.back')); ?>

                    </a>
                    <button type="submit" class="btn btn-black rounded col col-sm-7 m-1">
                        <?php echo e(trans('user::auth.send')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/auth/partner-registration/partner-registration.blade.php ENDPATH**/ ?>