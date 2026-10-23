

<?php $__env->startSection('title', trans('user::auth.register')); ?>

<?php $__env->startSection('content'); ?>
    <!-- <section class="form-wrap register-wrap">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner">
                <h2><?php echo e(trans('user::auth.register')); ?></h2>

                <form method="POST" action="<?php echo e(route('register.post')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="first-name">
                            <?php echo e(trans('user::auth.first_name')); ?><span>*</span>
                        </label>

                        <input type="text" name="first_name" value="<?php echo e(old('first_name')); ?>" id="first-name" class="form-control">

                        <?php $__errorArgs = ['first_name'];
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

                    <div class="form-group">
                        <label for="last-name">
                            <?php echo e(trans('user::auth.last_name')); ?><span>*</span>
                        </label>

                        <input type="text" name="last_name" value="<?php echo e(old('last_name')); ?>" id="last-name" class="form-control">

                        <?php $__errorArgs = ['last_name'];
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

                    <div class="form-group">
                        <label for="email">
                            <?php echo e(trans('user::auth.email')); ?><span>*</span>
                        </label>

                        <input type="text" name="email" value="<?php echo e(old('email')); ?>" id="email" class="form-control">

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

                    <div class="form-group">
                        <label for="password">
                            <?php echo e(trans('user::auth.password')); ?><span>*</span>
                        </label>

                        <input type="password" name="password" id="password" class="form-control">

                        <?php $__errorArgs = ['password'];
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

                    <div class="form-group">
                        <label for="confirm-password">
                            <?php echo e(trans('user::auth.confirm_password')); ?><span>*</span>
                        </label>

                        <input type="password" name="password_confirmation" id="confirm-password" class="form-control">

                        <?php $__errorArgs = ['password_confirmation'];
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

                    <div class="form-group p-t-5">
                        <?php echo Igoshev\Captcha\Facades\Captcha::getView() ?>
                        <input type="text" name="captcha" id="captcha" class="captcha-input" placeholder="<?php echo e(trans('storefront::layout.enter_captcha_code')); ?>">

                        <?php $__errorArgs = ['captcha'];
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

                    <div class="form-check terms-and-conditions">
                        <input type="hidden" name="privacy_policy" value="0">
                        <input type="checkbox" name="privacy_policy" value="1" id="terms" <?php echo e(old('privacy_policy', false) ? 'checked' : ''); ?>>

                        <label for="terms" class="form-check-label">
                            <?php echo e(trans('user::auth.i_agree_to_the')); ?> <a href="<?php echo e($privacyPageUrl); ?>"><?php echo e(trans('user::auth.privacy_policy')); ?></a>
                        </label>

                        <?php $__errorArgs = ['privacy_policy'];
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

                    <button type="submit" class="btn btn-primary btn-create-account" data-loading>
                        <?php echo e(trans('user::auth.create_account')); ?>

                    </button>
                </form>

                <?php echo $__env->make('public.auth.partials.social_login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <span class="have-an-account">
                    <?php echo e(trans('user::auth.already_have_an_account')); ?>

                </span>

                <a href="<?php echo e(route('login')); ?>" class="btn btn-default btn-sign-in">
                    <?php echo e(trans('user::auth.sign_in')); ?>

                </a>
            </div>
        </div>
    </section> -->

<section class="form-wrap register-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
    <div class="container">
        <div class="form-wrap-inner register-wrap-inner w-auto card py-3 col-md-17 col-lg-14 col-xl-12 mx-auto">
            <h2 class="text-left mb-2"><?php echo e(trans('user::auth.register')); ?></h2>
            <p class="text-muted mb-4"><?php echo e(trans('user::auth.registerforofferss')); ?></p>

            <form method="POST" action="<?php echo e(route('register.post')); ?>" id='registerform' class="checkout-form validated-form">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-9">
                        <h5 class="section-title border-0 mb-4"><?php echo e(trans('storefront::checkout.account_details')); ?></h4>
                            <div class="form-group floating-input">


                                <input type="text" name="first_name" value="<?php echo e(old('first_name')); ?>" id="first-name" class="form-control" placeholder=" ">
                                <label for="first-name">
                                    <?php echo e(trans('user::auth.first_name')); ?><span>*</span>
                                </label>
                                <?php $__errorArgs = ['first_name'];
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

                            <div class="form-group floating-input">

                                <input type="text" name="last_name" value="<?php echo e(old('last_name')); ?>" id="last-name" class="form-control" placeholder=" ">
                                <label for="last-name">
                                    <?php echo e(trans('user::auth.last_name')); ?><span>*</span>
                                </label>

                                <?php $__errorArgs = ['last_name'];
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
                            <!--                            <div class="form-group floating-input">
                                                            <input type="text" name="full_name" id="full-name" class="form-control" placeholder=" ">
                                                            <label for="full-name">
                                                                Full Name  <?php echo e(trans('user::auth.email')); ?><span>*</span>
                                                            </label>
                                                        </div>-->

                            <div class="form-group floating-input">
                                <input type="text" name="email" value="<?php echo e(old('email')); ?>" id="email" class="form-control" placeholder=" ">

                                <label for="email">
                                    <?php echo e(trans('user::auth.email')); ?><span>*</span>
                                </label>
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

                            <div class="form-group floating-input">
                                <input type="password" name="password" id="password" class="form-control" placeholder=" ">

                                <label for="password">
                                    <?php echo e(trans('user::auth.password')); ?><span>*</span>
                                </label>
                                <?php $__errorArgs = ['password'];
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

                            <div class="form-group floating-input">
                                <input type="password" name="password_confirmation" id="confirm-password" class="form-control" placeholder=" ">

                                <label for="confirm-password">
                                    <?php echo e(trans('user::auth.confirm_password')); ?><span>*</span>
                                </label>
                                <?php $__errorArgs = ['password_confirmation'];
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

                            <div class="form-group floating-input">
                                <input type="tel" maxlength="13" name="phone" value="<?php echo e(old('phone')); ?>" id="phone" class="form-control" placeholder="551234567">
                                <label for="phone">
                                    <?php echo e(trans('checkout::attributes.customer_phone')); ?><span>*</span>
                                </label>
                                <?php $__errorArgs = ['phone_number'];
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
                            <div class="form-group floating-input">
                                <textarea name="floor" id="floor" class="form-control">
                                <?php echo e(old('floor')); ?>

                                </textarea>
                                <label for="floor">
                                    <?php echo e(trans('checkout::attributes.floor')); ?>

                                </label>
                            </div>
                            <!--                            <div class="form-group floating-input">
                                                            <input type="text" name="birthday"  value="<?php echo e(old('birthday')); ?>" id="birthday" class="form-control">
                                                            <label for="birthday">
                                                                <?php echo e(trans('checkout::attributes.birthday')); ?> 
                                                            </label>
                                                            <?php $__errorArgs = ['birthday'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <span class="error-message"><?php echo e($message); ?></span>
                                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                        </div>-->
                    </div>

                    <!--                    <div class="col-md-9">
                                            <h5 class="section-title border-0 mb-4">
                                                <?php echo e(trans('checkout::attributes.adress_information')); ?>

                                            </h5>
                    
                                            <div class="d-flex">
                                            <div class="form-group floating-input ">
                                                <select onchange="changecity()" name="city" id="city"   value="<?php echo e(old('city')); ?>" class="form-control custom-select">
                    <?php
                    $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                    $cities_array = Modules\Page\Entities\City::pluck('id')->toArray();
                    ?>
                                                    <option value="" ><?php echo e(trans('checkout::attributes.billing.city')); ?></option>
                                                    <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option  value="<?php echo e($city['id']); ?>"><?php echo e($city['name']); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <label for="city">
                                                    <?php echo e(trans('checkout::attributes.city')); ?>  <span>*</span>
                                                </label>
                    
                                                <?php $__errorArgs = ['city'];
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
                    <?php $regions = Modules\Page\Entities\Region::wherein('city_id', $cities_array)->get(); ?>
                                            <div class="form-group floating-input ">
                                                <select name="region" id="region" value="<?php echo e(old('region')); ?>" class="form-control custom-select">
                                                    <option value="" ><?php echo e(trans('checkout::attributes.region')); ?></option>
                    
                                                </select>
                    
                                                <label for="region">
                                                    <?php echo e(trans('checkout::attributes.region')); ?>    <span>*</span>
                                                </label>
                                                <?php $__errorArgs = ['region'];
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
                                            </div>
                    
                                            <div class="form-group floating-input col p-0">
                                                <input type="text" name="block" id="block" value="<?php echo e(old('block')); ?>"  class="form-control" placeholder=" ">
                                                <label for="block">
                                                    <?php echo e(trans('checkout::attributes.block')); ?><span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input col p-0">
                                                <input type="text" name="street" id="street" value="<?php echo e(old('street')); ?>" class="form-control" placeholder=" ">
                                                <label for="street">
                                                    <?php echo e(trans('checkout::attributes.street')); ?><span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="avenue" id="avenue" value="<?php echo e(old('avenue')); ?>" class="form-control" placeholder=" ">
                                                <label for="avenue">
                                                    <?php echo e(trans('checkout::attributes.avenue')); ?>

                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="building" id="building" value="<?php echo e(old('building')); ?>" class="form-control" placeholder=" ">
                                                <label for="building">
                                                    <?php echo e(trans('checkout::attributes.building_house')); ?><span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="floor" id="floor" value="<?php echo e(old('floor')); ?>" class="form-control" placeholder=" ">
                                                <label for="floor">
                                                    <?php echo e(trans('checkout::attributes.floor')); ?>

                                                </label>
                                            </div>
                                            <div class="form-group floating-input">
                                                <input type="text" name="flat" id="flat" value="<?php echo e(old('flat')); ?>" class="form-control" placeholder=" ">
                                                <label for="flat">
                                                    <?php echo e(trans('checkout::attributes.flat')); ?>

                                                </label>
                                            </div>
                                        </div>-->
                </div>


                <button type="submit" class="btn btn-black signup-btn rounded w-100 py-2">
                    <?php echo e(trans('user::auth.create_account')); ?>

                </button>
            </form>

            <?php echo $__env->make('public.auth.partials.social_login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="text-center mt-3">
                <a href="<?php echo e(route('login')); ?>" class="gray-link">
                    <u><?php echo e(trans('user::auth.already_have_an_account')); ?></u>
                </a>
            </div>
        </div>
    </div>
    <select  id="p-nhb-back" style="display:none" >
        <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option class="region_<?php echo e($region['city_id']); ?>" data-val="<?php echo e($region['city_id']); ?>" value="<?php echo e($region['id']); ?>"><?php echo e($region['name']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.0/dist/js/datepicker-full.min.js"></script>
<script>
$(document).ready(function () {
    changecity();
});

function changecity() {
    var city = document.getElementById('city').value;
    var $options = $('#region')
            .val('')
            .find('option')
            .remove();
    $("#region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));

}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/auth/register.blade.php ENDPATH**/ ?>