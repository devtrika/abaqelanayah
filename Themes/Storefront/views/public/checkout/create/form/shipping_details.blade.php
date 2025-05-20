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
                    <div class="col-md-9">
                        <div class="form-group floating-input">
<!--                            <input
                                type="text"
                                name="shipping[city]"
                                :value="form.shipping.city"
                                id="shipping-city"
                                class="form-control"
                                @change="changeShippingCity($event.target.value)"
                            >-->
                              <select 
                    
                     name="shipping[city]"
                    :value="form.shipping.city"
                    id="shipping-city"              
                    @change="changeShippingCity($event.target.value)"
                    onchange="changeshippingcity();"
                    class="form-control custom-select">
                    <?php
                    $cities = Modules\Page\Entities\City::where('is_active','1')->get();
                    $cities_array = Modules\Page\Entities\City::where('is_active','1')->pluck('id')->toArray();
                    ?>
                    <option >{{ trans('checkout::attributes.shipping.city') }}</option>
                    @foreach($cities as $city)
                    @if(Auth::check())
                    <option {{$city['id'] ==Auth::user()->city ?'selected':'' }}  value="{{$city['id']}}">{{$city['name']}}</option>
                    @else
                    <option  value="{{$city['id']}}">{{$city['name']}}</option>

                    @endif
                    @endforeach
                </select>
                            <label for="shipping-city">
                                {{ trans('checkout::attributes.shipping.city') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.city')"
                                v-text="errors.get('shipping.city')"
                            >
                            </span>
                        </div>
                    </div>

                    <div class="col-md-9">
                          <div class="form-group floating-input">
                <?php $regions = Modules\Page\Entities\Region::wherein('city_id', $cities_array)->get(); ?>
                <select 
                     name="shipping[region]"
                    :value="form.shipping.region"
                    id="shipping-region"              
                    @change="changeShippingRegion($event.target.value)"
                    class="form-control custom-select">
                    <option  >{{ trans('checkout::attributes.region') }}</option>

                    @foreach($regions as $region)

                    @if(Auth::check())
                    <option {{$region['id'] ==Auth::user()->region?'selected':'' }} class="region_{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
                    @else
                    <option  class="shippingregion_{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>

                    @endif
                    @endforeach
                </select>
   <label for="shipping-region">
        {{ trans('checkout::attributes.region') }}<span>*</span>
    </label>

                <span
                    class="error-message"
                    v-if="errors.has('shipping.region')"
                    v-text="errors.get('shipping.region')"
                    >
                </span>
            </div>
                        
                   
<!--                        <div class="form-group floating-input">
                            <input
                                type="text"
                                name="shipping[zip]"
                                :value="form.shipping.zip"
                                id="shipping-zip"
                                class="form-control"
                                @change="changeShippingZip($event.target.value)"
                            >
                            <label for="shipping-zip">
                                {{ trans('checkout::attributes.shipping.zip') }}<span>*</span>
                            </label>

                            <span
                                class="error-message"
                                v-if="errors.has('shipping.zip')"
                                v-text="errors.get('shipping.zip')"
                            >
                            </span>
                        </div>-->
                    </div>

                    <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="shipping[block]"
                        v-model="form.shipping.block"
                        id="shipping-block"
                        class="form-control"
                        >
                    <label for="shipping-block">
                        {{ trans('checkout::attributes.block') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="block" value="{{Auth::user()->block}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('shipping.block')"
                        v-text="errors.get('shipping.block')"
                        >
                    </span>
                </div></div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="shipping[street]"
                        v-model="form.shipping.street"
                        id="shipping-street"
                        class="form-control"
                        >
                    <label for="shipping-street">
                        {{ trans('checkout::attributes.street') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="street" value="{{Auth::user()->street}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('shipping.street')"
                        v-text="errors.get('shipping.street')"
                        >
                    </span>
                </div>
            </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="shipping[avenue]"
                        v-model="form.shipping.avenue"
                        id="shipping-avenue"
                        class="form-control"
                        >
                    <label for="shipping-avenue">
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
                        name="shipping[building]"
                        v-model="form.shipping.building"
                        id="shipping-building"
                        class="form-control"
                        >
                    <label for="shipping-building">
                        {{ trans('checkout::attributes.building_house') }}<span>*</span>
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="building" value="{{Auth::user()->building}}">

                    @endif

                    <span
                        class="error-message"
                        v-if="errors.has('shipping.building')"
                        v-text="errors.get('shipping.building')"
                        >
                    </span>
                </div>
            </div>
            <div class="col-md-9">
                <div class="form-group floating-input">
                    <input
                        type="text"
                        name="shipping[floor]"
                        v-model="form.shipping.floor"
                        id="shipping-floor"
                        class="form-control"
                        >
                    <label for="shipping-floor">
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
                        name="shipping[floor]"
                        v-model="form.shipping.flat"
                        id="shipping-flat"
                        class="form-control"
                        >
                    <label for="shipping-flat">
                        {{ trans('checkout::attributes.flat') }}
                    </label>
                    @if(Auth::check())
                    <input type="hidden" name="" ref="flat" value="{{Auth::user()->flat}}">

                    @endif
                </div>
            </div>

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

 <select  id="p-nhb-back" style="display:none" >
                                @foreach($regions as $region)
                                <option class="region_{{$region['city_id']}}" data-val="{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
                                @endforeach
                            </select>
