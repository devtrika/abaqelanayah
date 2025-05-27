@extends('public.layout')

@section('title', trans('user::auth.register'))

@section('content')
    <!-- <section class="form-wrap register-wrap">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner">
                <h2>{{ trans('user::auth.register') }}</h2>

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="form-group">
                        <label for="first-name">
                            {{ trans('user::auth.first_name') }}<span>*</span>
                        </label>

                        <input type="text" name="first_name" value="{{ old('first_name') }}" id="first-name" class="form-control">

                        @error('first_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last-name">
                            {{ trans('user::auth.last_name') }}<span>*</span>
                        </label>

                        <input type="text" name="last_name" value="{{ old('last_name') }}" id="last-name" class="form-control">

                        @error('last_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">
                            {{ trans('user::auth.email') }}<span>*</span>
                        </label>

                        <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control">

                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">
                            {{ trans('user::auth.password') }}<span>*</span>
                        </label>

                        <input type="password" name="password" id="password" class="form-control">

                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">
                            {{ trans('user::auth.confirm_password') }}<span>*</span>
                        </label>

                        <input type="password" name="password_confirmation" id="confirm-password" class="form-control">

                        @error('password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group p-t-5">
                        @captcha
                        <input type="text" name="captcha" id="captcha" class="captcha-input" placeholder="{{ trans('storefront::layout.enter_captcha_code') }}">

                        @error('captcha')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check terms-and-conditions">
                        <input type="hidden" name="privacy_policy" value="0">
                        <input type="checkbox" name="privacy_policy" value="1" id="terms" {{ old('privacy_policy', false) ? 'checked' : '' }}>

                        <label for="terms" class="form-check-label">
                            {{ trans('user::auth.i_agree_to_the') }} <a href="{{ $privacyPageUrl }}">{{ trans('user::auth.privacy_policy') }}</a>
                        </label>

                        @error('privacy_policy')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-create-account" data-loading>
                        {{ trans('user::auth.create_account') }}
                    </button>
                </form>

                @include('public.auth.partials.social_login')

                <span class="have-an-account">
                    {{ trans('user::auth.already_have_an_account') }}
                </span>

                <a href="{{ route('login') }}" class="btn btn-default btn-sign-in">
                    {{ trans('user::auth.sign_in') }}
                </a>
            </div>
        </div>
    </section> -->

<section class="form-wrap register-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
    <div class="container">
        <div class="form-wrap-inner register-wrap-inner w-auto card py-3 col-md-17 col-lg-14 col-xl-12 mx-auto">
            <h2 class="text-left mb-2">{{ trans('user::auth.register') }}</h2>
            <p class="text-muted mb-4">{{ trans('user::auth.registerforofferss') }}</p>

            <form method="POST" action="{{ route('register.post') }}" id='registerform' class="checkout-form validated-form">
                @csrf
                <div class="row">
                    <div class="col-md-9">
                        <h5 class="section-title border-0 mb-4">{{ trans('storefront::checkout.account_details') }}</h4>
                            <div class="form-row">
                        <div class="form-group floating-input">
                                <input type="text" name="first_name" value="{{ old('first_name') }}" id="first-name" class="form-control" placeholder=" ">
                                <label for="first-name">
                                    {{ trans('user::auth.first_name') }}<span>*</span>
                                </label>
                                @error('first_name')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group floating-input">

                                <input type="text" name="last_name" value="{{ old('last_name') }}" id="last-name" class="form-control" placeholder=" ">
                                <label for="last-name">
                                    {{ trans('user::auth.last_name') }}<span>*</span>
                                </label>

                                @error('last_name')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                            <!--                            <div class="form-group floating-input">
                                                            <input type="text" name="full_name" id="full-name" class="form-control" placeholder=" ">
                                                            <label for="full-name">
                                                                Full Name  {{ trans('user::auth.email') }}<span>*</span>
                                                            </label>
                                                        </div>-->

                            <div class="form-group floating-input">
                                <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control" placeholder=" ">

                                <label for="email">
                                    {{ trans('user::auth.email') }}<span>*</span>
                                </label>
                                @error('email')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group floating-input">
                                <input type="password" name="password" id="password" class="form-control" placeholder=" ">

                                <label for="password">
                                    {{ trans('user::auth.password') }}<span>*</span>
                                </label>
                                @error('password')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group floating-input">
                                <input type="password" name="password_confirmation" id="confirm-password" class="form-control" placeholder=" ">

                                <label for="confirm-password">
                                    {{ trans('user::auth.confirm_password') }}<span>*</span>
                                </label>
                                @error('password_confirmation')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group floating-input">
                                <input type="tel" maxlength="13" name="phone" value="{{ old('phone') }}" id="phone" class="form-control" placeholder="551234567">
                                <label for="phone">
                                    {{ trans('checkout::attributes.customer_phone') }}<span>*</span>
                                </label>
                                @error('phone_number')
                                <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group floating-input">
                                <textarea name="floor" id="floor" class="form-control">
                                {{ old('floor') }}
                                </textarea>
                                <label for="floor">
                                    {{ trans('checkout::attributes.floor') }}
                                </label>
                            </div>
                            <!--                            <div class="form-group floating-input">
                                                            <input type="text" name="birthday"  value="{{ old('birthday') }}" id="birthday" class="form-control">
                                                            <label for="birthday">
                                                                {{ trans('checkout::attributes.birthday') }} 
                                                            </label>
                                                            @error('birthday')
                                                            <span class="error-message">{{ $message }}</span>
                                                            @enderror
                                                        </div>-->
                    </div>

                    <!--                    <div class="col-md-9">
                                            <h5 class="section-title border-0 mb-4">
                                                {{ trans('checkout::attributes.adress_information') }}
                                            </h5>
                    
                                            <div class="d-flex">
                                            <div class="form-group floating-input ">
                                                <select onchange="changecity()" name="city" id="city"   value="{{ old('city') }}" class="form-control custom-select">
                    <?php
                    $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                    $cities_array = Modules\Page\Entities\City::pluck('id')->toArray();
                    ?>
                                                    <option value="" >{{ trans('checkout::attributes.billing.city') }}</option>
                                                    @foreach($cities as $city)
                                                    <option  value="{{$city['id']}}">{{$city['name']}}</option>
                                                    @endforeach
                                                </select>
                                                <label for="city">
                                                    {{ trans('checkout::attributes.city') }}  <span>*</span>
                                                </label>
                    
                                                @error('city')
                                                <span class="error-message">{{ $message }}</span>
                                                @enderror
                                            </div>
                    <?php $regions = Modules\Page\Entities\Region::wherein('city_id', $cities_array)->get(); ?>
                                            <div class="form-group floating-input ">
                                                <select name="region" id="region" value="{{ old('region') }}" class="form-control custom-select">
                                                    <option value="" >{{ trans('checkout::attributes.region') }}</option>
                    
                                                </select>
                    
                                                <label for="region">
                                                    {{ trans('checkout::attributes.region') }}    <span>*</span>
                                                </label>
                                                @error('region')
                                                <span class="error-message">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            </div>
                    
                                            <div class="form-group floating-input col p-0">
                                                <input type="text" name="block" id="block" value="{{ old('block') }}"  class="form-control" placeholder=" ">
                                                <label for="block">
                                                    {{ trans('checkout::attributes.block') }}<span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input col p-0">
                                                <input type="text" name="street" id="street" value="{{ old('street') }}" class="form-control" placeholder=" ">
                                                <label for="street">
                                                    {{ trans('checkout::attributes.street') }}<span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="avenue" id="avenue" value="{{ old('avenue') }}" class="form-control" placeholder=" ">
                                                <label for="avenue">
                                                    {{ trans('checkout::attributes.avenue') }}
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="building" id="building" value="{{ old('building') }}" class="form-control" placeholder=" ">
                                                <label for="building">
                                                    {{ trans('checkout::attributes.building_house') }}<span>*</span>
                                                </label>
                                            </div>
                    
                                            <div class="form-group floating-input">
                                                <input type="text" name="floor" id="floor" value="{{ old('floor') }}" class="form-control" placeholder=" ">
                                                <label for="floor">
                                                    {{ trans('checkout::attributes.floor') }}
                                                </label>
                                            </div>
                                            <div class="form-group floating-input">
                                                <input type="text" name="flat" id="flat" value="{{ old('flat') }}" class="form-control" placeholder=" ">
                                                <label for="flat">
                                                    {{ trans('checkout::attributes.flat') }}
                                                </label>
                                            </div>
                                        </div>-->
                </div>


                <button type="submit" class="btn btn-black signup-btn rounded w-100 py-2">
                    {{ trans('user::auth.create_account') }}
                </button>
            </form>

            @include('public.auth.partials.social_login')

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="gray-link">
                    <u>{{ trans('user::auth.already_have_an_account') }}</u>
                </a>
            </div>
        </div>
    </div>
    <select  id="p-nhb-back" style="display:none" >
        @foreach($regions as $region)
        <option class="region_{{$region['city_id']}}" data-val="{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
        @endforeach
    </select>
</section>
@endsection
@push('scripts')
{{-- datepicker --}}
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.0/dist/js/datepicker-full.min.js"></script>
<script>
$(document).ready(function () {
    changecity();
});

function changecity() {
    var city = document.getElementById('city').value;
    var $options = $('#region')
            .val('')
            .find('option')
            .remove();
    $("#region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));

}
</script>
@endpush
