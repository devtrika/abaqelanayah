<div class="billing-details">
    <h4 class="section-title">{{ trans('storefront::checkout.billing_details') }}</h4>

    <div class="row">
        <div class="col-md-9">
            <div class="form-group floating-input mt-3">
                <input
                    type="text"
                    name="billing[first_name]"
                    v-model="form.billing.first_name"
                    id="billing-first-name"
                    class="form-control"
                    >
                <label for="billing-first-name">
                    {{ trans('checkout::attributes.billing.first_name') }}<span>*</span>
                </label>
                @if(Auth::check())
                <input type="hidden" name="" ref="first_name" value="{{Auth::user()->first_name}}">

                @endif
                <span
                    class="error-message"
                    v-if="errors.has('billing.first_name')"
                    v-text="errors.get('billing.first_name')"
                    >
                </span>
            </div>
        </div>

        <div class="col-md-9">
            <div class="form-group floating-input mt-3">
                <input
                    type="text"
                    name="billing[last_name]"
                    v-model="form.billing.last_name"
                    id="billing-last-name"
                    class="form-control"
                    >
                <label for="billing-last-name">
                    {{ trans('checkout::attributes.billing.last_name') }}<span>*</span>
                </label>
                @if(Auth::check())
                <input type="hidden" name="" ref="last_name" value="{{Auth::user()->last_name}}">

                @endif
                <span
                    class="error-message"
                    v-if="errors.has('billing.last_name')"
                    v-text="errors.get('billing.last_name')"
                    >
                </span>
            </div>
        </div>

        <div class="col-md-18">
            <div class="form-group floating-input">
                <input
                    type="text"
                    name="billing[address_1]"
                    v-model="form.billing.address_1"
                    id="billing-address-1"
                    class="form-control"
                    >
                <label for="billing-address-1">
                    {{ trans('checkout::attributes.street_address') }}<span>*</span>
                </label>
                @if(Auth::check())
                <input type="hidden" name="" ref="address" value="{{ Auth::user()->floor}}">

                @endif

                <span
                    class="error-message"
                    v-if="errors.has('billing.address_1')"
                    v-text="errors.get('billing.address_1')"
                    >
                </span>
            </div>

            <div class="form-group floating-input">
                <input
                    type="text"
                    name="billing[address_2]"
                    v-model="form.billing.address_2"
                    id="billing-address-2"
                    class="form-control"
                    >
                <label for="billing-address-2">
                    {{ trans('checkout::attributes.billing.address_2') }}
                </label>
            </div>
        </div>
        <div class="col-md-9">
            <div class="form-group floating-input">
                <select
                    name="billing[country]"
                    :value="form.billing.country"
                    id="billing-country"
                    class="form-control custom-select"
                    @change="changeBillingCountry($event.target.value)"
                    >
                    <option
                        v-for="(name, code) in countries"
                        :value="code"
                        v-text="name"
                        >
                    </option>
                </select>

                <label for="billing-country">
                    {{ trans('checkout::attributes.billing.country') }}<span>*</span>
                </label>

                <span
                    class="error-message"
                    v-if="errors.has('billing.country')"
                    v-text="errors.get('billing.country')"
                    >
                </span>
            </div>
        </div>

        <div class="col-md-9">
            <div class="form-group floating-input">
                <input
                    type="text"
                    name="billing[floor]"
                    v-model="form.billing.floor"
                    id="billing-floor"
                    class="form-control"
                    value="علامة مميزة"
                    >
                <label for="billing-floor">
                    {{ trans('checkout::attributes.floor') }}<span>*</span>
                </label>
                @if(Auth::check())
                <input type="hidden" name="" ref="floor" value="{{Auth::user()->floor}}">

                @endif
                <span
                    class="error-message"
                    v-if="errors.has('billing.floor')"
                    v-text="errors.get('billing.floor')"
                    >
                </span>
            </div>
        </div>

    </div>
</div>


