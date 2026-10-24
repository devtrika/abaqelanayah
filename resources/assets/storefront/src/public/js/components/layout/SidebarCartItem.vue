<template>
    <div class="sidebar-cart-item">
        <a :href="productUrl(cartItem.product)" class="product-image">
            <img
                :src="baseImage(cartItem.product)"
                :class="{ 'image-placeholder': ! hasBaseImage(cartItem.product) }"
                alt="product image"
            >
        </a>

        <div class="product-info shopping-cart-table">
            <a :href="productUrl(cartItem.product)" class="product-name" :title="cartItem.product.name">
                {{ cartItem.product.name }}
            </a>

            <ul class="list-inline product-options">
                <li v-for="option in cartItem.options" :key="option.id">
                    <label>{{ option.name }}:</label> {{ optionValues(option) }}
                </li>
            </ul>

            <bdi class="product-quantity">
                <!-- {{ cartItem.qty }} x  -->
                <span v-html="cartItem.unitPrice.inCurrentCurrency.formatted"></span>
            </bdi>

            <div class="d-flex align-items-center">
                <small class="mr-2 m-0">Qty</small>
                <div class="number-picker">

                    <div class="input-group-quantity">
                        <button type="button" class="btn btn-number btn-minus" @click="updateQuantity(cartItem, Number(cartItem.qty) - 1)" :disabled="cartItem.qty == 1">
                            <i class="las la-angle-left"></i>
                        </button>

                        <input
                            type="text"
                            :value="cartItem.qty"
                            min="1"
                            :max="cartItem.product.manage_stock ? cartItem.product.qty : ''"
:maxlength="3"
                            class="form-control input-number input-quantity"
                            @input="updateQuantity(cartItem, $event.target.value)"
                            @keydown.up="updateQuantity(cartItem, cartItem.qty + 1)"
                            @keydown.down="updateQuantity(cartItem, cartItem.qty - 1)"
                        >

                        <button type="button" class="btn btn-number btn-plus" @click="updateQuantity(cartItem, Number(cartItem.qty) + 1)">
                            <i class="las la-angle-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="remove-cart-item">
            <button class="btn-remove" @click="remove">
                <i class="las la-times"></i>
            </button>
        </div>
    </div>
</template>

<script>
    import store from '../../store';
    import ProductHelpersMixin from '../../mixins/ProductHelpersMixin';

    export default {
        mixins: [
            ProductHelpersMixin,
        ],

        props: ['cartItem'],
        created() {
            console.log(this.cartItem);
        },

        methods: {
            optionValues(option) {
                let values = [];

                for (let value of option.values) {
                    values.push(value.label);
                }

                return values.join(', ');
            },

            remove() {
                store.removeCartItem(this.cartItem);

                $.ajax({
                    method: 'DELETE',
                    url: route('cart.items.destroy', { cartItemId: this.cartItem.id }),
                }).then((cart) => {
                    store.updateCart(cart);
                });
            },

            exceedsMaxStock(cartItem, qty) {
                return cartItem.product.manage_stock && cartItem.product.qty < qty;
            },

            updateQuantity(cartItem, qty) {
                console.log("first");
                if (qty < 1 || this.exceedsMaxStock(cartItem, qty)) {
                    return;
                }

                if (isNaN(qty)) {
                    qty = 1;
                }

                this.loadingOrderSummary = true;

                cartItem.qty = qty;

                $.ajax({
                    method: 'PUT',
                    url: route('cart.items.update', { cartItemId: cartItem.id }),
                    data: { qty: qty || 1 },
                }).then((cart) => {
                    store.updateCart(cart);
                    console.log("updated");
                    console.log("cart");
                }).catch((xhr) => {
                    this.$notify(xhr.responseJSON.message);
                }).always(() => {
                    this.loadingOrderSummary = false;
                });
            },
        },
    };
</script>
