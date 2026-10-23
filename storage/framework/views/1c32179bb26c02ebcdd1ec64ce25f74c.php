<?php if(setting('cookie_bar_enabled') && json_decode(Cookie::get('show_cookie_bar', true))): ?>
    <cookie-bar inline-template>
        <div class="cookie-bar-wrap bg-white shadow border-top" :class="{ show: show }">
            <div class="container d-flex justify-content-center">
                <div class="col-18">
                    <div class="row justify-content-center">
                        <div class="cookie-bar w-100 justify-content-between">
                            <div class="cookie-bar-text text-dark">
                                <?php echo trans('storefront::layout.the_website_uses_cookies'); ?>

                            </div>

                            <div class="cookie-bar-action">
                                <button class="btn btn-black btn-accept" @click="accept">
                                    <?php echo e(trans('storefront::layout.got_it')); ?>

                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </cookie-bar>
<?php endif; ?>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/layout/cookie_bar.blade.php ENDPATH**/ ?>