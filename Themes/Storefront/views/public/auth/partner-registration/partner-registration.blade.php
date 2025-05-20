@extends('public.layout')

@section('title', trans('user::auth.registerasbrands'))

@section('content')
<section class="flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
    <div class="container">
        <div class="card col-md-13 col-lg-9 mx-auto py-3">
            <h3 class="text-left">{{ trans('user::auth.registerasbrands') }}</h3>

            <form class="validated-form mt-4 validated-form" method="POST" id='registerpartner'  action="{{ route('addnewpartner') }}">
                @csrf
                <div class="form-group floating-input">
                    <input type="text" name="name" id="name" class="form-control">
                    <label for="partner-name">{{ trans('user::auth.brandname') }}<span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="number" min="1" name="students_number" id="students_number" class="form-control">
                    <label for="students-number">{{ trans('user::auth.brandstudentnumber') }}<span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="text" name="devices_number" id="devices_number" class="form-control">
                    <label for="devices-number">{{ trans('user::auth.devicesnumber') }}<span>*</span></label>
                </div>

                <div class="form-group floating-input">
                    <input type="email" name="email" id="email" class="form-control">
                    <label for="partner-email">{{ trans('user::auth.brandemall') }}<span>*</span></label>
                </div>

                <div class="row">
<!--                    <div class="col-sm-9">
                        <div class="form-group floating-input">
                            <select name="country" id="country" class="form-control custom-select">
                                <option value="1">one</option>
                                <option value="2">two</option>
                            </select>
                            <label for="country">الدولة<span>*</span></label>
                        </div>
                    </div>-->

                    <div class="col-sm-18">
                        <div class="form-group floating-input">
                          <select onchange="changecity()" name="city" id="city"   class="form-control custom-select">
                                <?php
                                $cities = Modules\Page\Entities\City::where('is_active', '1')->get();
                                ?>
                              <option value="">{{ trans('checkout::attributes.billing.city') }}</option>
                                @foreach($cities as $city)
                                <option   value="{{$city['id']}}">{{$city['name']}}</option>
                                @endforeach
                            </select>
                            <label for="city">
                                {{ trans('checkout::attributes.city') }}  <span>*</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group floating-input">
                    <textarea name="more_details" id="more-details" class="form-control"></textarea>
                    <label for="more-details">{{ trans('user::auth.othernotes') }}</label>
                </div>


                <div class="mt-1 d-flex justify-content-center">
                    <a href="{{ route('home') }}" class="btn btn-outline-black rounded col col-sm-7 m-1">
                        {{ trans('user::auth.back') }}
                    </a>
                    <button type="submit" class="btn btn-black rounded col col-sm-7 m-1">
                        {{ trans('user::auth.send') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
