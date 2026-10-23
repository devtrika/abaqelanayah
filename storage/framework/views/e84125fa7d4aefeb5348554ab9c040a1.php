<div class="filter-section-wrap">
    <div class="filter-section-header">
        <h4 class="section-title d-lg-none">
            <?php echo e(trans('storefront::products.filters')); ?>

        </h4>

        <i class="las la-times sidebar-filter-close"></i>
    </div>

    <div class="filter-section-inner custom-scrollbar">
        <div class="filter-section">
            <?php if($categories->isNotEmpty()): ?>
            <h4 class="section-title pb-2 mb-3 d-none d-lg-block">
                <?php echo e(trans('storefront::products.browse_categories')); ?>

            </h4>

            <h6 class="d-lg-none"><?php echo e(trans('storefront::products.browse_categories')); ?></h6>

            <div class="browse-categories-wrap mb-4">
                <?php echo $__env->make('public.products.index.browse_categories', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endif; ?>

<!--            <h4 class="section-title pb-2 d-none d-lg-block" style="display: none">
                <?php echo e(trans('storefront::products.filters')); ?>

            </h4>-->

            <h6  style="display: none"><?php echo e(trans('storefront::products.price')); ?></h6>

            <div class="filter-price"  style="display: none !important;">
                <form @submit.prevent="fetchProducts">

                    <div class="price-input">
                        <div class="form-group">
                            <small class="mb-1 d-block"><?php echo e(trans('storefront::products.price_form')); ?></small>
                            <input
                                type="number"
                                id="price-from"
                                class="form-control price-from"
                                :value="queryParams.fromPrice"
                                @change="updatePriceRange($event.target.value, null)"
                                ref="fromPrice"
                            >
                        </div>

                        <div class="form-group">
                            <small class="mb-1 d-block"><?php echo e(trans('storefront::products.price_to')); ?></small>
                            <input
                                type="number"
                                id="price-to"
                                class="form-control price-to"
                                :value="queryParams.toPrice"
                                @change="updatePriceRange(null, $event.target.value)"
                                ref="toPrice"
                            >
                        </div>
                    </div>

                    <div ref="priceRange" @change="fetchProducts"></div>
                </form>
            </div>

        </div>

        <div v-for="attribute in attributeFilters" :key="attribute.id" class="filter-section" v-cloak>
            <h6 v-text="attribute.name"></h6>

            <div class="filter-checkbox">
                <div v-for="value in attribute.values" :key="value.id" class="form-check">
                    <input
                        type="checkbox"
                        :name="attribute.slug"
                        :id="'attribute-' + value.id"
                        :checked="isFilteredByAttribute(attribute.slug, value.value)"
                        @click="toggleAttributeFilter(attribute.slug, value.value)"
                    >

                    <label :for="'attribute-' + value.id" v-text="value.value"></label>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /Users/trika/Desktop/Tasawk/fleetcart/Themes/Storefront/views/public/products/index/filter.blade.php ENDPATH**/ ?>