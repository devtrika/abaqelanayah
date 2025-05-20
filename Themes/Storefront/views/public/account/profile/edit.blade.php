@extends('public.account.layout')

@section('title', trans('storefront::account.pages.my_profile'))

@section('account_breadcrumb')
<li class="active">{{ trans('storefront::account.pages.my_profile') }}</li>
@endsection

@section('panel')
<div class="panel mb-4">
    <div class="panel-header">
        <h4>{{ trans('storefront::account.pages.my_profile') }}</h4>
    </div>

    <div class="panel-body">
        <div class="my-profile">
            <form method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('put')

                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group floating-input">
                            <input type="text" name="first_name" value="{{ old('first_name', $account->first_name) }}" id="first-name" class="form-control" placeholder=" ">

                            <label for="first-name">
                                {{ trans('storefront::account.profile.first_name') }}<span>*</span>
                            </label>
                            @error('first_name')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="last_name" value="{{ old('last_name', $account->last_name) }}" id="last-name" class="form-control" placeholder=" ">

                            <label for="last-name">
                                {{ trans('storefront::account.profile.last_name') }}<span>*</span>
                            </label>
                            @error('last_name')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <input type="text" name="email" value="{{ old('email', $account->email) }}" disabled="disabled" id="email" class="form-control" placeholder=" ">

                            <label for="email">
                                {{ trans('checkout::attributes.customer_email') }}<span>*</span>
                            </label>
                            @error('email')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <input type="text" maxlength="13" name="phone" value="{{ old('phone', $account->phone) }}" id="phone" class="form-control" placeholder=" ">

                            <label for="phone">
                                {{ trans('checkout::attributes.customer_phone') }}<span>*</span>
                            </label>
                            @error('phone')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="birthday"  value="{{ old('birthday', $account->birthday) }}" id="birthday" class="form-control">
                            <label for="birthday">
                                {{ trans('checkout::attributes.birthday') }} <span>*</span>
                            </label>
                            @error('birthday')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="password" name="password" id="password" class="form-control" placeholder=" ">

                            <label for="password">
                                {{ trans('storefront::account.profile.password') }}
                            </label>
                            @error('password')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="password" name="password_confirmation" id="confirm-password" class="form-control" placeholder=" ">

                            <label for="confirm-password">
                                {{ trans('storefront::account.profile.confirm_password') }}
                            </label>
                            @error('password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-9">

                        <div class="form-group floating-input ">
                            <select onchange="changecity()" name="city" id="city"   class="form-control custom-select">
                                <?php
                                $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                                $cities_array = Modules\Page\Entities\City::pluck('id')->toArray();
                                ?>
                                <option value="">{{ trans('checkout::attributes.billing.city') }}</option>
                                @foreach($cities as $city)
                                <option {{$city['id'] ==$account->city ?'selected':'' }}  value="{{$city['id']}}">{{$city['name']}}</option>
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
                            <select name="region" id="region"  class="form-control custom-select">
                                <option  >{{ trans('checkout::attributes.region') }}</option>

                                @foreach($regions as $region)
                                <option {{$region['id'] ==$account->region ?'selected':'' }} class="region_{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
                                @endforeach
                            </select>
                            <label for="region">
                                {{ trans('checkout::attributes.region') }}    <span>*</span>
                            </label>
                            @error('region')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input col p-0">
                            <input type="text" name="block" id="block" value="{{ old('block', $account->block) }}"  class="form-control" placeholder=" ">
                            <label for="block">
                                {{ trans('checkout::attributes.block') }}<span>*</span>
                            </label>

                            @error('block')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input col p-0">
                            <input type="text" name="street" id="street" value="{{ old('street', $account->street) }}" class="form-control" placeholder=" ">
                            <label for="street">
                                {{ trans('checkout::attributes.street') }}<span>*</span>
                            </label>

                            @error('street')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="avenue" id="avenue" value="{{ old('avenue', $account->avenue) }}" class="form-control" placeholder=" ">
                            <label for="avenue">
                                {{ trans('checkout::attributes.avenue') }}
                            </label>

                            @error('avenue')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="building" id="building" value="{{ old('building', $account->building) }}" class="form-control" placeholder=" ">
                            <label for="building">
                                {{ trans('checkout::attributes.building_house') }}<span>*</span>
                            </label>

                            @error('building')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="floor" id="floor" value="{{ old('floor', $account->floor) }}" class="form-control" placeholder=" ">
                            <label for="floor">
                                {{ trans('checkout::attributes.floor') }}
                            </label>

                            @error('floor')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <input type="text" name="flat" id="flat" value="{{ old('flat', $account->flat) }}" class="form-control" placeholder=" ">
                            <label for="flat">
                                {{ trans('checkout::attributes.flat') }}
                            </label>
                        </div>
                    </div>



                </div>

                <button type="submit" class="btn btn-lg btn-black" data-loading>
                    {{ trans('storefront::account.profile.save_changes') }}
                </button>
            </form>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h4>{{ trans('user::auth.partners') }}</h4>
    </div>
    <?php
    $lang = Config::get('app.locale');

    $users = Modules\Brand\Entities\BrandUser::where('user_id', $account['id'])->whereNull('deleted_at')->first();
    $brands = \Modules\Brand\Entities\Brand::where('is_active', '1')->get();
    $name = '';
    $nums = '';
    if ($users) {
        $names = \Modules\Brand\Entities\Brand::where('id', $users['brand_id'])->first();
        if ($names)
            $name = $names['name'];
        $nums = $users['nums'];
    }
    ?>

    <?php
    $lang = Config::get('app.locale');
    ?>
    <div class="panel-body">
        <div class="my-profile pt-0">
            <form method="POST" action="{{ route('updatepartners') }}" id='partnerform' class="validated-form">
                @csrf
                <h4 class="mt-3 mb-4">
                    @if(!$users)
                    <span>{{ trans('user::auth.no_partners') }}</span>
                    @elseif($users['status'] == '2')
                    <span class="text-danger">{{ trans('user::auth.partners_notaccept') }}</span>
                    @elseif($users['status'] == '1')
                    <span> {{ trans('user::auth.yespartners') . ' ' .$name}} </span>
                    @elseif(!$users['status'])
                    <span class="text-warning">{{ trans('user::auth.partners_wiating') }}</span>
                    @endif
                </h4>
                <div class="row">
                    <div class="col-md-9 m-b-30 order-2 order-md-1">
                        <div class="form-group floating-input">
                            <select name="brand_id" id="brand_id" @if($users && $users['status']== '1' && $name) disabled @endif  class="form-control custom-select">
                                <option value="">{{ trans('brand::brands.brands') }}</option>
                                @foreach($brands as $brand)

                                <option {{$users['brand_id'] ==$brand['id'] ?'selected' :'' }} value="{{$brand['id']}}">{{$brand['name']}}</option>
                                @endforeach
                            </select>
                            <label for="brand_id">
                                {{ trans('user::auth.partner_name') }} <span>*</span>
                            </label>
                            <input type="hidden" name="user_id" value="{{$account['id']}}" >
                            <input type="hidden" name="fullname" value="{{$account['first_name'] .' '.  $account['last_name']}}" >
                        </div>
                        <div class="form-group floating-input">
                            <input type="number" name="nums" id="nums" value="{{$nums}}" @if($users && $users['status']== '1' && $name) readonly @endif class="form-control" placeholder=" ">

                            <label for="nums">
                                {{ trans('user::auth.identify_number') }}  <span>*</span>
                            </label>
                        </div>
@if(!($users && $users['status']== '1' && $name))
                        <button type="submit" class="btn btn-lg btn-black" data-loading>
                            {{ trans('storefront::account.profile.save_changes') }}
                        </button>
@endif
                    </div>

                    <div class="col-md-9 m-b-30 order-1 order-md-2">
                        <div class="partner-image d-flex justify-content-center justify-content-md-end">
                            @if($users && $users['status']== '1' && $name)
                            <?php
                            $brandm = \Modules\Brand\Entities\Brand::where('id', $users['brand_id'])->first();
                            ?>
                            @if($brandm)
                            <img src="{{$brandm->getLogoAttribute()['path']}}" alt="partner-image" class="mw-100">
                            @endif
                            @endif
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<select  id="p-nhb-back" style="display:none" >
    @foreach($regions as $region)
    <option {{$region['id'] ==$account->region ?'selected':'' }} class="region_{{$region['city_id']}}" data-val="{{$region['city_id']}}" value="{{$region['id']}}">{{$region['name']}}</option>
    @endforeach
</select>
@endsection

@push('scripts')
{{-- datepicker --}}
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.0/dist/js/datepicker-full.min.js"></script>
<script>
                                $(document).ready(function () {
                                    debugger
                                    changecity();
                                });

                                function changecity() {
                                    var city = document.getElementById('city').value;
                                    var $options = $('#region')
                                            .val('')
                                            .find('option')
                                            .remove();
                                    $("#region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));
                                    $("#region").val('{!! $account["region"] !!}');
                                }

</script>
@endpush
