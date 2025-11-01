import store from '../../store';
import Errors from '../../Errors';
import CartHelpersMixin from '../../mixins/CartHelpersMixin';
import ProductHelpersMixin from '../../mixins/ProductHelpersMixin';

export default {
    mixins: [
        CartHelpersMixin,
        ProductHelpersMixin,
    ],

    props: ['gateways', 'countries'],

    data() {
        return {
            form: {
                billing: {},
                shipping: {},
            },
            states: {
                billing: {},
                shipping: {},
            },
            placingOrder: false,
            errors: new Errors(),
            stripe: null,
            stripeCardElement: null,
            stripeError: null,
        };
    },

    computed: {
        firstCountry() {
            return Object.keys(this.countries)[0];
        },

        hasBillingStates() {
            return Object.keys(this.states.billing).length !== 0;
        },

        hasShippingStates() {
            return Object.keys(this.states.shipping).length !== 0;
        },

        hasNoPaymentMethod() {
            debugger
            return Object.keys(this.gateways).length + 1 === 0;
        },

        firstPaymentMethod() {
            debugger
            return 'knet';
        },

        shouldShowPaymentInstructions() {
            return ['bank_transfer', 'check_payment'].includes(this.form.payment_method);
        },

        paymentInstructions() {
            if (this.shouldShowPaymentInstructions) {
                return this.gateways[this.form.payment_method].instructions;
            }
        },
    },

    watch: {
//        'form.billing.city': function (newCity) {
//            if (newCity) {
//                this.addTaxes();
//            }
//        },
//
//        'form.shipping.city': function (newCity) {
//            if (newCity) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.region': function (newRegion) {
//            if (newRegion) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.region': function (newRegion) {
//            if (newRegion) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.block': function (newblock) {
//            if (newblock) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.block': function (newblock) {
//            if (newblock) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.avenue': function (avenue) {
//            if (avenue) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.avenue': function (avenue) {
//            if (avenue) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.building': function (building) {
//            if (building) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.building': function (building) {
//            if (building) {
//                this.addTaxes();
//            }
//        },
        'form.billing.floor': function (floor) {
            if (floor) {
                this.addTaxes();
            }
        }, 'form.shipping.floor': function (floor) {
            if (floor) {
                this.addTaxes();
            }
        },
//        'form.billing.flat': function (flat) {
//            if (flat) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.flat': function (flat) {
//            if (flat) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.street': function (street) {
//            if (street) {
//                this.addTaxes();
//            }
//        }, 'form.shipping.street': function (street) {
//            if (street) {
//                this.addTaxes();
//            }
//        },
//        'form.billing.zip': function (newZip) {
//            if (newZip) {
//                this.addTaxes();
//            }
//        },
//
//        'form.shipping.zip': function (newZip) {
//            if (newZip) {
//                this.addTaxes();
//            }
//        },

//        'form.billing.state': function (newState) {
//            if (newState) {
//                this.addTaxes();
//            }
//        },
//
//        'form.shipping.state': function (newState) {
//            if (newState) {
//                this.addTaxes();
//            }
//        },

        'form.ship_to_a_different_address': function () {
            this.addTaxes();
        },

        'form.terms_and_conditions': function () {
            this.errors.clear('terms_and_conditions');
        },

        'form.payment_method': function (newPaymentMethod) {
            if (newPaymentMethod === 'paypal') {
                this.$nextTick(this.renderPayPalButton);
            }
            if (newPaymentMethod !== 'knet') {
                this.stripeError = '';
            }
            if (newPaymentMethod !== 'nbk') {
                this.stripeError = '';
            }
            if (newPaymentMethod !== 'stripe') {
                this.stripeError = '';
            }
        },
    },

    created() {
        this.changeBillingCountry(this.firstCountry);
        this.changeShippingCountry(this.firstCountry);

        this.$nextTick(() => {
            if (this.firstPaymentMethod) {
                this.changePaymentMethod(this.firstPaymentMethod);
            }

            if (this.firstShippingMethod) {
                this.updateShippingMethod(this.firstShippingMethod);
            }

            if (window.Stripe) {
                this.stripe = window.Stripe(FleetCart.stripePublishableKey);

                this.renderStripeElements();
            }
        });
    },

    mounted() {
        debugger
        if (document.getElementById('checkedin').value) {
            this.form.customer_email = this.$refs.email.value;
            this.form.customer_phone = this.$refs.phone.value;
            this.form.billing.first_name = this.$refs.first_name.value;
            this.form.billing.last_name = this.$refs.last_name.value;
            this.form.billing.address_1 = this.$refs.address.value;
//            this.form.billing.city = this.$refs.city.value;
//            this.form.billing.region = this.$refs.region.value;
            /////////////////////////////////////
//            this.form.billing.block = this.$refs.block.value;
//            this.form.billing.street = this.$refs.street.value;
//            this.form.billing.avenue = this.$refs.avenue.value;
//            this.form.billing.building = this.$refs.building.value;
            this.form.billing.floor = this.$refs.floor.value;
//            this.form.billing.flat = this.$refs.flat.value;
            //////////////////////////

        }
    },

    methods: {
//        changeBillingCity(city) {
//            this.$set(this.form.billing, 'city', city);
//        },
//
//        changeShippingCity(city) {
//            this.$set(this.form.shipping, 'city', city);
//        },
//        changeShippingRegion(region) {
//            this.$set(this.form.shipping, 'region', region);
//        },
//        changeBillingRegion(region) {
//            this.$set(this.form.billing, 'region', region);
//        },
////////////////////////////////////////////
// changeShippingBlock(block) {
//            this.$set(this.form.shipping, 'block', block);
//        },
//        changeBillingBlock(block) {
//            this.$set(this.form.billing, 'block', block);
//        }, changeShippingStreet(street) {
//            this.$set(this.form.shipping, 'street', street);
//        },
//        changeBillingStreet(street) {
//            this.$set(this.form.billing, 'street', street);
//        }, changeShippingAvenue(avenue) {
//            this.$set(this.form.shipping, 'avenue', avenue);
//        },
//        changeBillingAvenue(avenue) {
//            this.$set(this.form.billing, 'avenue', avenue);
//        }, changeShippingBuilding(building) {
//            this.$set(this.form.shipping, 'building', building);
//        },
//        changeBillingBuilding(building) {
//            this.$set(this.form.billing, 'building', building);
//        }, changeShippingRegion(region) {
//            this.$set(this.form.shipping, 'region', region);
//        },
//        changeBillingRegion(region) {
//            this.$set(this.form.billing, 'region', region);
//        }, changeShippingRegion(region) {
//            this.$set(this.form.shipping, 'region', region);
//        },
//        changeBillingRegion(region) {
//            this.$set(this.form.billing, 'region', region);
//        },
////////////////////////////////////////
//        changeShippingZip(zip) {
//            this.$set(this.form.shipping, 'zip', zip);
//        },

        changeBillingCountry(country) {
            this.$set(this.form.billing, 'country', country);

            this.fetchStates(country, (states) => {
                this.$set(this.states, 'billing', states);
                this.$set(this.form.billing, 'state', '');
            });
        },
  discountedPrice(originalPrice) {
      // خصم 15%
      return originalPrice * 0.85;
    },
        changeShippingCountry(country) {
            this.$set(this.form.shipping, 'country', country);

            this.fetchStates(country, (states) => {
                this.$set(this.states, 'shipping', states);
                this.$set(this.form.shipping, 'state', '');
            });
        },

        fetchStates(country, callback) {
            $.ajax({
                method: 'GET',
                url: route('countries.states.index', {code: country}),
            }).then(callback);
        },

        changeBillingState(state) {
            this.$set(this.form.billing, 'state', state);
        },

        changeShippingState(state) {
            this.$set(this.form.shipping, 'state', state);
        },

        changePaymentMethod(paymentMethod) {
            this.$set(this.form, 'payment_method', paymentMethod);
        },

        changeShippingMethod(shippingMethod) {
            this.$set(this.form, 'shipping_method', shippingMethod.name);
        },

        addTaxes() {
            this.loadingOrderSummary = true;

            $.ajax({
                method: 'POST',
                url: route('cart.taxes.store'),
                data: this.form,
            }).then((cart) => {
                store.updateCart(cart);
            }).catch((xhr) => {
                this.$notify(xhr.responseJSON.message);
            }).always(() => {
                this.loadingOrderSummary = false;
            });
        },

        placeOrder() {
            if (!this.form.terms_and_conditions) {
                return;
            }
            this.placingOrder = true;

            $.ajax({
                method: 'POST',
                url: route('checkout.create'),
                data: this.form,
            }).then((response) => {
                debugger;
                if (response.redirectUrl) {
                    window.location.href = response.redirectUrl;
                } else if (this.form.payment_method === 'nbk') {
                    window.location.href = '/nbk/' + response;
                } else if (this.form.payment_method === 'stripe') {
                    this.confirmStripePayment(response);
                } else if (this.form.payment_method === 'razorpay') {
                    this.confirmRazorpayPayment(response);
                } else {
                    this.confirmOrder(response.orderId, this.form.payment_method);
                }
            }).catch((xhr) => {
                debugger;
                if (xhr.status === 422) {
                    this.errors.record(xhr.responseJSON.errors);
                }

                this.$notify(xhr.responseJSON.message);

                this.placingOrder = false;
            });
        },

        confirmOrder(orderId, paymentMethod, params = {}) {
            $.ajax({
                method: 'GET',
                url: route('checkout.complete.store', {orderId, paymentMethod, ...params}),
            }).then(() => {
                window.location.href = route('checkout.complete.show');
            }).catch((xhr) => {
                this.placingOrder = false;
                this.loadingOrderSummary = false;

                this.deleteOrder(orderId);
                this.$notify(xhr.responseJSON.message);
            });
        },

        deleteOrder(orderId) {
            if (!orderId) {
                return;
            }

            $.ajax({
                method: 'GET',
                url: route('checkout.payment_canceled.store', {orderId}),
            });
        },

        renderPayPalButton() {
            let vm = this;
            let response;

            window.paypal.Buttons({
                async createOrder() {
                    try {
                        response = await $.ajax({
                            method: 'POST',
                            url: route('checkout.create'),
                            data: vm.form,
                        });

                        return response.resourceId;
                    } catch (xhr) {
                        if (xhr.status === 422) {
                            vm.errors.record(xhr.responseJSON.errors);
                        } else {
                            vm.$notify(xhr.responseJSON.message);
                        }
                    }
                },
                onApprove() {
                    vm.loadingOrderSummary = true;

                    vm.confirmOrder(response.orderId, 'paypal', response);
                },
                onError() {
                    vm.deleteOrder(response.orderId);
                },
                onCancel() {
                    vm.deleteOrder(response.orderId);
                },
            }).render('#paypal-button-container');
        },

        renderStripeElements() {
            this.stripeCardElement = this.stripe.elements().create('card', {
                hidePostalCode: true,
            });

            this.stripeCardElement.mount('#stripe-card-element');
        },

        async confirmStripePayment( { orderId, clientSecret }) {
            let result = await this.stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: this.stripeCardElement,
                    billing_details: {
                        email: this.form.customer_email,
                        name: `${this.form.billing.first_name} ${this.form.billing.last_name}`,
                        address: {
//                            city: this.form.billing.city,
//                            country: this.form.billing.country,
                            line1: this.form.billing.address_1,
                            line2: this.form.billing.address_2,
//                            postal_code: this.form.billing.zip,
//                            region: this.form.billing.region,
                            ////////////////////////////////////////
//                            block: this.form.billing.block,
//                            street: this.form.billing.street,
//                            avenue: this.form.billing.avenue,
//                            building: this.form.billing.building,
                            floor: this.form.billing.floor
//                            flat: this.form.billing.flat,

                        },
                    },
                },
            });

            if (result.error) {
                this.placingOrder = false;
                this.stripeError = result.error.message;

                this.deleteOrder(orderId);
            } else {
                this.confirmOrder(orderId, 'stripe', result);
        }
        },

        confirmRazorpayPayment(razorpayOrder) {
            this.placingOrder = false;

            let vm = this;

            new window.Razorpay({
                key: FleetCart.razorpayKeyId,
                name: FleetCart.storeName,
                description: `Payment for order #${razorpayOrder.receipt}`,
                image: FleetCart.storeLogo,
                order_id: razorpayOrder.id,
                handler(response) {
                    vm.placingOrder = true;

                    vm.confirmOrder(razorpayOrder.receipt, 'razorpay', response);
                },
                modal: {
                    ondismiss() {
                        vm.deleteOrder(razorpayOrder.receipt.receipt);
                    },
                },
                prefill: {
                    name: `${vm.form.billing.first_name} ${vm.form.billing.last_name}`,
                    email: vm.form.customer_email,
                    contact: vm.form.customer_phone,
                },
            }).open();
        },
    },
};
