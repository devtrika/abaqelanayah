

<?php $__env->startSection('title', 'Partners'); ?>

<?php $__env->startSection('content'); ?>
<section class="partners-page">
    <div class="intro-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mt-4">
                    <div class="intro-image">
                        <img src="/custom-theme/images/bundles/2.png" alt="partners image" class="mw-100">
                    </div>
                </div>

                <div class="col-md-12 mt-4">
                    <div class="intro-text">
                        <h2 class="heading-lg mb-4">Lorem ipsum, dolor sit amet.</h2>
                        <h5 class="text-content">With COVID-19 drastically changing everyday life, the world needs to
                            adapt, and so do we By Making Distance Learning Easier For all schools, universities, or
                            technical colleges students and teachers Gain access to special offers on Samsung's Devices
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container p-0">
        <div class="partners">
            <div class="container">
                <h2 class="heading-md text-center mb-4">Bundles For All Students</h2>

                <div class="grid-view-products col-xl-15 mx-auto p-0">
                    <!-- should display top four products
                        you could use product-card component
                        i used html just for test -->

                    <div class="col" v-for="i in 4">
                        <div class="product-card">
                            <div class="product-card-top">
                                <a href="https://fleetcart.envaysoft.com/en/products/meolin-charm-creative-twisted-crystal-pendant-necklace-fashion-stylish"
                                    class="product-image"><img
                                        src="https://fleetcart.envaysoft.com/storage/media/2M83s7WSSIzNhPps7tDDLihAaftXeQJ0v5k2ojDd.webp"
                                        alt="product image" class=""></a>


                                <ul class="list-inline product-badge">
                                    <li class="badge badge-success">
                                        Discount -11%
                                    </li>
                                </ul>
                            </div>
                            <div class="product-card-middle">
                                <a href="https://fleetcart.envaysoft.com/en/products/meolin-charm-creative-twisted-crystal-pendant-necklace-fashion-stylish"
                                    class="product-name">
                                    <h6 class="text-center">Meolin Charm Creative Twisted Crystal
                                        Pendant Necklace Fashion Stylish</h6>
                                </a>

                                <div
                                    class="product-price product-price-clone m-auto text-center d-block">
                                    SAR&nbsp;13.35 <span class="previous-price">SAR&nbsp;15.00</span>
                                </div>

                            </div>
                            <div class="d-flex actions mt-1 flex-wrap justify-content-center">
                                <button class="btn mt-1 buy-btn col">Buy</button>
                                <button title="Wishlist" class="btn mt-1 wishlist-btn mx-1"><i
                                        class="la-heart lar"></i></button>
                                <button title="Compare"
                                    class="btn mt-1 compare-btn col">Compare</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/bundles-page/index.blade.php ENDPATH**/ ?>