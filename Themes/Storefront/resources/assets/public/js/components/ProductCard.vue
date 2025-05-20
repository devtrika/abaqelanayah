<template>
    <div class="product-card">
        <div class="product-card-top">
            <a :href="productUrl" class="product-image">
                <img :src="baseImage" :class="{ 'image-placeholder': ! hasBaseImage }" alt="product image">
            </a>

            <ul class="list-inline product-badge">
                <li class="badge badge-danger" v-if="product.is_out_of_stock">
                    {{ $trans('storefront::product_card.out_of_stock') }}
                </li>

                <li class="badge badge-primary" v-else-if="product.is_new">
                    {{ $trans('storefront::product_card.new') }}
                </li>

                <!-- <li class="badge badge-success" v-if="product.has_percentage_special_price">
                    Discount -{{ product.special_price_percent }}%
                </li> -->

                <li class="badge badge-success" v-if="product.special_price && Number(product.price.amount) > Number(product.special_price.amount)">
                    {{ $trans('storefront::product_card.has_offer') }}
                </li>
            </ul>
        </div>

        <div class="product-card-middle">
            <!-- <ProductRating :ratingPercent="product.rating_percent" :reviewCount="product.reviews.length"/> -->

            <a :href="productUrl" class="product-name">
                <h6 class="text-center">{{ product.name }}</h6>
            </a>


            <div class="product-price product-price-clone m-auto text-center d-block"
                 v-html="product.formatted_price" v-if="isAuthUser"></div>
        </div>

        <div class="d-flex actions mt-1 flex-wrap justify-content-center">
            <!-- cart actions -->
            <!-- <button
                v-if="hasNoOption || product.is_out_of_stock"
                class="btn btn-primary btn-add-to-cart"
                :class="{ 'btn-loading': addingToCart }"
                :disabled="product.is_out_of_stock"
                @click="addToCart"
            >
                <i class="las la-cart-arrow-down"></i>
                {{ $trans('storefront::product_card.add_to_cart') }}
            </button> -->

            <!-- <a
                v-else
                :href="productUrl"
                class="btn btn-primary btn-add-to-cart"
            >
                <i class="las la-eye"></i>
                {{ $trans('storefront::product_card.view_options') }}
            </a> -->

            <button
                    class="btn mt-1 buy-btn col"
                    :class="{ 'btn-loading': addingToCart }"
                    :disabled="product.is_out_of_stock"
                    @click="addToCart"
            >
                 {{ $trans('storefront::product_card.add_to_cart') }}
                <!-- <i class="las la-cart-arrow-down"></i> -->
            </button>

            <!-- this button will remove the product from wish list -->
            <button
                    class="btn mt-1 ml-1 wishlist-btn"
                    :class="{ 'active': inWishlist, 'mx-1': !is_bundle }"
                    :title="$trans('storefront::product_card.wishlist')"
                    @click="removeWishListItem"
                    v-if="wishListView && !is_bundle"
            >
                <i class="la-heart" :class="inWishlist ? 'las' : 'lar'"></i>
            </button>

            <button
                    class="btn mt-1 ml-1 wishlist-btn"
                    :class="{ 'active': inWishlist, 'mx-1': !is_bundle }"
                    :title="$trans('storefront::product_card.wishlist')"
                    @click="syncWishlist"
                    v-if="!wishListView"
            >
                <i class="la-heart" :class="inWishlist ? 'las' : 'lar'"></i>
            </button>

            <button
                    v-if=" !is_bundle"
                    class="btn mt-1 compare-btn col"
                    :class="{ 'active': inCompareList }"
                    :title="$trans('storefront::product_card.compare')"
                    @click="syncCompareList"
            >
                {{$trans('storefront::product_card.compare')}}
                <!-- <i class="las la-random"></i> -->
            </button>
        </div>
    </div>
</template>

<script>
    import ProductRating from './ProductRating.vue';
    import ProductCardMixin from '../mixins/ProductCardMixin';

    export default {
        data() {
            return {
                isAuthUser: window.FleetCart.isAuthUser
            }
        },
        components: {ProductRating},

        mixins: [
            ProductCardMixin,
        ],
        methods: {
            removeWishListItem() {
                eventBus.$emit("removeProduct", this.product);
            }
        },

        props: ['product', 'wishListView', 'is_bundle'],
        created() {
            console.log('is Bundle', this.is_bundle)
            console.log("test..........");
            console.log(this.product);
            console.log(this.wishListView);
        },
    };
</script>
