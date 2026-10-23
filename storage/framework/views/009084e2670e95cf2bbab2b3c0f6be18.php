

<?php $__env->startSection('title', 'Refund Order'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="shopping-cart order-details-wrap py-5 px-0 my-0 mx-auto col-sm-15 col-md-12 col-lg-10 col-xl-15">
        <form class="shopping-cart-inner">
            <h3 class="section-title">إرجاع المنتجات</h3>
            <div class="table-responsive">
                <table class="table table-borderless shopping-cart-table">
                    <thead>
                        <tr>
                            <th class="px-2">الصورة</th>
                            <th>اسم المنتج</th>
                            <th>سعر الوحدة</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th class="w-auto"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="i in 2" :key="i">
                            <td class="px-2">
                                <div class="form-check black-color d-flex align-items-center">
                                    <div class="form-group">
                                        <input type="checkbox" name="refunded-products" :value="'productId' + i"
                                            :id="'productId' + i">
                                        <label class="form-check-label d-block" :for="'productId' + i"></label>
                                    </div>
                                    <div class="product-image">
                                        <img src="/custom-theme/images/product/1.png" alt="product image">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="#" class="product-name">اسم المنتج اسم المنتج</a>

                                
                                <ol class="pl-3 bundle-items">
                                    <li class="text-muted">
                                        اسم المنتج
                                        ( <span class="item-quantity">1</span> x <span class="item-price">١١٫٩٠٠ د.ك.</span> )
                                    </li>
                                    <li class="text-muted">
                                        اسم المنتج
                                        ( <span class="item-quantity">1</span> x <span class="item-price">١١٫٩٠٠ د.ك.</span> )
                                    </li>
                                </ol>
                            </td>
                            <td>
                                <label>Unit Price:</label>
                                <span class="product-price">١١٫٩٠٠ د.ك.‏</span>
                            </td>
                            <td>
                                <label>Quantity:</label>
                                <span>1</span>
                            </td>
                            <td>
                                <label>Line Total:</label>
                                <span class="product-price">١١٫٩٠٠ د.ك.‏</span>
                            </td>
                            <td class="w-auto"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-lg-9 mt-5">
                    <div class="order-details-bottom align-items-start">
                        <ul class="list-inline order-summary-list">
                            <li>
                                <label>المجموع الفرعي</label>
                                <span class="price-amount">
                                    ١١٫٩٠٠ د.ك.‏
                                </span>
                            </li>
                            <li>
                                <label>الضريبة</label>
                                <span class="price-amount">
                                    ١١٫٩٠٠ د.ك.‏
                                </span>
                            </li>
                        </ul>
                        <div class="order-summary-total">
                            <label>المجموع</label>
                            <span class="total-price">
                                ١١٫٩٠٠ د.ك.‏
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9 mt-5">
                    <div class="form-group floating-input">
                        <textarea name="refund-reason" id="refund-reason" class="form-control" rows="5"></textarea>
                        <label for="refund-reason">يرجى كتابة سبب الإرجاع<span>*</span></label>
                    </div>
                </div>

                <div class="col-18 text-center">
                    <button class="btn btn-primary col-lg-7 py-2">تقديم طلب الإرجاع</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/refund-order/refund-order.blade.php ENDPATH**/ ?>