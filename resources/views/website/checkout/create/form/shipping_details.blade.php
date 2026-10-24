<div class="shipping-details">
    <div class="row">
        <div class="col-md-18">
            <div class="form-group ship-to-different-address-label">
                <div class="form-check black-color">
                    <input
                        type="checkbox"
                        name="ship_to_a_different_address"
                        v-model="form.ship_to_a_different_address"
                        id="ship-to-different-address"
                        >

                    <label for="ship-to-different-address" class="form-check-label">
                        {{ trans('checkout::attributes.ship_to_a_different_address') }}
                    </label>
                </div>
            </div>

            <div class="ship-to-different-address-form" v-show="form.ship_to_a_different_address" v-cloak>
                <h4 class="section-title">{{ trans('storefront::checkout.shipping_details') }}</h4>

                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group floating-input mt-3">
                            <input
                                type="text"
                                name="shipping[first_name]"
                                v-model="form.shipping.first_name"
                                id="shipping-first-name"
                                class="form-control"
                                >
                            <label for="shipping-first-name">
                                {{ trans('checkout::attributes.shipping.first_name') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.first_name')"
                                v-text="errors.get('shipping.first_name')"
                                >
                            </span>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="form-group floating-input mt-3">
                            <input
                                type="text"
                                name="shipping[last_name]"
                                v-model="form.shipping.last_name"
                                id="shipping-last-name"
                                class="form-control"
                                >
                            <label for="shipping-last-name">
                                {{ trans('checkout::attributes.shipping.last_name') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.last_name')"
                                v-text="errors.get('shipping.last_name')"
                                >
                            </span>
                        </div>
                    </div>

                    <div class="col-md-18">
                        <div class="form-group floating-input">
                            <input
                                type="text"
                                name="shipping[address_1]"
                                v-model="form.shipping.address_1"
                                id="shipping-address-1"
                                class="form-control"
                                >

                            <label for="shipping-address-1">
                                {{ trans('checkout::attributes.street_address') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.address_1')"
                                v-text="errors.get('shipping.address_1')"
                                >
                            </span>
                        </div>

                        <div class="form-group floating-input">
                            <input
                                type="text"
                                name="shipping[address_2]"
                                v-model="form.shipping.address_2"
                                class="form-control"
                                id="shipping-address-2"
                                >
                            <label for="shipping-address-2">
                                {{ trans('checkout::attributes.shipping.address_2') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group floating-input">
                            <select
                                name="shipping[country]"
                                :value="form.shipping.country"
                                id="shipping-country"
                                class="form-control arrow-black"
                                @change="changeShippingCountry($event.target.value)"
                                >
                                <option
                                    v-for="(name, code) in countries"
                                    :value="code"
                                    v-text="name"
                                    >
                                </option>
                            </select>

                            <label for="shipping-country">
                                {{ trans('checkout::attributes.shipping.country') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.country')"
                                v-text="errors.get('shipping.country')"
                                >
                            </span>
                        </div>
                    </div>
                 
<!--                    <div class="col-md-9">
                        <div class="form-group floating-input">
                            <input
                                type="text"
                                name="shipping[floor]"
                                v-model="form.shipping.floor"
                                id="shipping-floor"
                                class="form-control"
                                >
                            <label for="shipping-floor">
                                {{ trans('checkout::attributes.floor') }}<span>*</span>
                            </label>
                            @if(Auth::check())
                            <input type="hidden" name="" ref="floor" value="{{Auth::user()->floor}}">

                            @endif
                            
                            <span
                                class="error-message"
                                v-if="errors.has('shipping.floor')"
                                v-text="errors.get('shipping.floor')"
                                >
                            </span>
                        </div>
                    </div>-->
                    

                    <!--                    <div class="col-md-9">
                                            <div class="form-group floating-input">
                                                <input
                                                    type="text"
                                                    name="shipping[state]"
                                                    :value="form.shipping.state"
                                                    id="shipping-state"
                                                    class="form-control"
                                                    v-if="! hasShippingStates"
                                                    @change="changeShippingState($event.target.value)"
                                                >
                    
                                                <select
                                                    name="shipping[state]"
                                                    v-model="form.shipping.state"
                                                    id="shipping-state"
                                                    class="form-control arrow-black"
                                                    v-else
                                                    v-cloak
                                                >
                                                    <option value="">{{ trans('storefront::checkout.please_select') }}</option>
                    
                                                    <option
                                                        v-for="(name, code) in states.shipping"
                                                        :value="code"
                                                        v-text="name"
                                                    >
                                                    </option>
                                                </select>
                    
                                                
                                                <label for="shipping-state">
                                                    {{ trans('checkout::attributes.shipping.state') }}<span>*</span>
                                                </label>
                    
                                                <span
                                                    class="error-message"
                                                    v-if="errors.has('shipping.state')"
                                                    v-text="errors.get('shipping.state')"
                                                >
                                                </span>
                                            </div>
                                        </div>-->
                </div>
            </div>
        </div>
    </div>
</div>


