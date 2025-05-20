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
                <input type="hidden" name="" ref="address" value="{{ Modules\Page\Entities\City::where('id',Auth::user()->city)->first()['name'] .' _ ' .  Modules\Page\Entities\Region::where('id',Auth::user()->region)->first()['name']
                                                        . ' _ ' . Auth::user()->block. ' _ ' . Auth::user()->street. ' _ ' . Auth::user()->avenue. ' _ ' . Auth::user()->building. ' _ ' . Auth::user()->floor. ' _ ' . Auth::user()->flat}}">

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
                <select 

                    name="billing[city]"
                    :value="form.billing.city"
                    id="billing-city"              
                    @change="changeBillingCity($event.target.value)"
                    onchange="changecity();"
                    class="form-control custom-select">
                        <?php
                        $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                        $cities_array = Modules\Page\Entities\City::where('is_active', '1')->pluck('id')->toArray();
                        ?>
                    <option >{{ trans('checkout::attributes.billing.city') }}</option>
                    @foreach($cities as $city)
                    @if(Auth::check())
                    <option {{$city['id'] ==Auth::user()->city ?'selected':'' }}  value="{{$city['id']}}">{{$city['name']}}</option>
                    @else
                    <option  value="{{$city['id']}}">{{$city['name']}}</option>

                    @endif
                    @endforeach
                </select>
                @if(Auth::check())
                <input type="hidden" name="" ref="city" value="{{Auth::user()->city}}">

                @endif
<!--                <input
        type="text"
        name="billing[city]"
        :value="form.billing.city"
        id="billing-city"
        class="form-control"
        @change="changeBillingCity($event.target.value)"
    >-->
                <label for="billing-city">
                    {{ trans('checkout::attributes.billing.city') }}<span>*</span>
                </label>

                <span
                    class="error-message"
                    v-if="errors.has('billing.city')"
                    v-text="errors.get('billing.city')"
                    >
                </span>
            </div>
        </div>

    <div class="col-md-9">
            <div class="form-group floating-input">
                <?php $regions = Modules\Page\Entities\Region::wherein('city_id', $cities_array)->get(); ?>
                <select 
                    name="billing[region]"
                    :value="form.billing.region"
                    id="billing-region"              
                    @change="changeBillingRegion($event.target.value)"
                    class="form-control custom-select">
                    <option  >{{ trans('checkout::attributes.region') }}</option>

                    @foreach($regions as $region)

                    @if(Auth::check())
                    <option {{$region['id'] ==Auth::user()->region?'selected':'' }} class="region_{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
                    @else
                    <option  class="region_{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>

                    @endif
                    @endforeach
                </select>

                @if(Auth::check())
                <input type="hidden" name="" ref="region" value="{{Auth::user()->region}}">

                @endif
<!--                <input
        type="text"
        name="billing[zip]"
        :value="form.billing.zip"
        id="billing-zip"
        class="form-control"
        @change="changeBillingZip($event.target.value)"
    >
                -->    <label for="billing-region">
                    {{ trans('checkout::attributes.region') }}<span>*</span>
                </label>

                <span
                    class="error-message"
                    v-if="errors.has('billing.region')"
                    v-text="errors.get('billing.region')"
                    >
                </span>
            </div>
   </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="billing[block]"
                        v-model="form.billing.block"
                        id="billing-block"
                        class="form-control"
                        >
                    <label for="billing-block">
                        {{ trans('checkout::attributes.block') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="block" value="{{Auth::user()->block}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('billing.block')"
                        v-text="errors.get('billing.block')"
                        >
                    </span>
                </div></div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="billing[street]"
                        v-model="form.billing.street"
                        id="billing-street"
                        class="form-control"
                        >
                    <label for="billing-street">
                        {{ trans('checkout::attributes.street') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="street" value="{{Auth::user()->street}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('billing.street')"
                        v-text="errors.get('billing.street')"
                        >
                    </span>
                </div>
            </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="billing[avenue]"
                        v-model="form.billing.avenue"
                        id="billing-avenue"
                        class="form-control"
                        >
                    <label for="billing-avenue">
                        {{ trans('checkout::attributes.avenue') }}
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="avenue" value="{{Auth::user()->avenue}}">

                    @endif
                </div>
            </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="billing[building]"
                        v-model="form.billing.building"
                        id="billing-building"
                        class="form-control"
                        >
                    <label for="billing-building">
                        {{ trans('checkout::attributes.building_house') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="building" value="{{Auth::user()->building}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('billing.building')"
                        v-text="errors.get('billing.building')"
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
                        >
                    <label for="billing-floor">
                        {{ trans('checkout::attributes.floor') }}
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="floor" value="{{Auth::user()->floor}}">

                    @endif
                </div>
            </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="billing[floor]"
                        v-model="form.billing.flat"
                        id="billing-flat"
                        class="form-control"
                        >
                    <label for="billing-flat">
                        {{ trans('checkout::attributes.flat') }}
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="flat" value="{{Auth::user()->flat}}">

                    @endif
                </div>
            </div>


       




        <!--        <div class="col-md-9">
                    <div class="form-group floating-input">
                        <input
                            type="text"
                            name="billing[state]"
                            :value="form.billing.state"
                            id="billing-state"
                            class="form-control"
                            v-if="! hasBillingStates"
                            @change="changeBillingState($event.target.value)"
                        >
                        <label for="billing-state">
                            {{ trans('checkout::attributes.billing.state') }}<span>*</span>
                        </label>
        
                        <select
                            name="billing[state]"
                            v-model="form.billing.state"
                            id="billing-state"
                            class="form-control arrow-black"
                            v-else
                            v-cloak
                        >
                            <option value="">{{ trans('storefront::checkout.please_select') }}</option>
        
                            <option
                                v-for="(name, code) in states.billing"
                                :value="code"
                                v-text="name"
                            >
                            </option>
                        </select>
        
                        <span
                            class="error-message"
                            v-if="errors.has('billing.state')"
                            v-text="errors.get('billing.state')"
                        >
                        </span>
                    </div>
                </div>-->
    </div>
</div>


