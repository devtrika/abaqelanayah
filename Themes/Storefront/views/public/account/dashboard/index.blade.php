@extends('public.account.layout')

@section('title', trans('storefront::account.pages.dashboard'))

@section('panel')
{{-- @if ($recentOrders->isNotEmpty())
        <div class="panel">
            <div class="panel-header">
                <h4>{{ trans('storefront::account.dashboard.recent_orders') }}</h4>

<a href="{{ route('account.orders.index') }}">
    {{ trans('storefront::account.dashboard.view_all') }}
</a>
</div>

<div class="panel-body">
    @include('public.account.partials.orders_table', ['orders' => $recentOrders])
</div>
</div>
@endif --}}

<div class="panel">
    <div class="panel-header">
        <h4>{{ trans('storefront::account.dashboard.account_information') }}</h4>

        <a href="{{ route('account.profile.edit') }}">
            {{ trans('storefront::account.dashboard.edit') }}
        </a>
    </div>

    <div class="panel-body">
        <ul class="list-inline user-info">
            <li>
                <i class="las la-user-circle"></i>
                                    <span>{{ $account->full_name }}</span>
                                    </li>

                                    <li>
                                        <i class="las la-envelope"></i>
                                        <span>{{ $account->email }}</span>
                                    </li>
                                    <li>
                                        <i class="las la-phone"></i>
                                        <span>{{ $account->phone }}</span>
                                    </li>
                                    <li>
                                        <i class="las la-calendar"></i>
                                        <span>{{ $account->birthday}}</span>
                                    </li>
                                    <li>
                                        <i class="las la-map-marker"></i>
                                        <span>{{ Modules\Page\Entities\City::where('id',$account->city)->first()['name'] .' _ ' .  Modules\Page\Entities\Region::where('id',$account->region)->first()['name']
                                                        . ' _ ' . $account->block. ' _ ' . $account->street. ' _ ' . $account->avenue. ' _ ' . $account->building. ' _ ' . $account->floor. ' _ ' . $account->flat}}</span>
                                    </li>
                                    </ul>
                            </div>
                        </div>
 <?php
                                    $lang = Config::get('app.locale');
                                    $users = Modules\Brand\Entities\BrandUser::where('user_id', $account['id'])->whereNull('deleted_at')->first();
                                    $name = '';
                                    $nums = '';
                                    if ($users) {
                                        $names = \Modules\Brand\Entities\Brand::where('id', $users['brand_id'])->first();
                                        if ($names)
                                            $name = $names['name'];
                                        $nums = $users['nums'];
                                    }
                                    ?>
                        <div class="panel">
                            <div class="panel-header">
                                <h4>{{ trans('brand::brands.brands') }}</h4>
@if(!($users && $users['status']== '1' && $name))
                                <a href="{{ route('account.profile.edit') }}">
                                    {{ trans('storefront::account.dashboard.edit') }}
                                </a>
@endif
                            </div>

                            <div class="panel-body">

                                <div class="col-md-9 mt-4">
                                   
                                    <h4>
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
                                    <hr>
                                    <!-- 
                                        if membership data exists diasplay it and it will be disabled 
                                        if not exist dont display any data just change text of edit btn to membership registration
                                    -->
                                    <div class="form-group floating-input">
                                        <input type="text" name="partner_name" value="{{$name}}" id="partner-name" class="form-control bg-transparent" placeholder=" " disabled>
                                        <label for="partner-name">
                                            {{ trans('user::auth.partner_name') }}
                                        </label>
                                    </div>



                                    <div class="form-group floating-input">
                                        <input type="number" name="member_name" value="{{$nums}}" id="member-name" class="form-control bg-transparent" placeholder=" " disabled>
                                        <label for="member-name">
                                            {{ trans('user::auth.identify_number') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-9 m-b-30 order-1 order-md-2">
                                    <div class="partner-image d-flex justify-content-center justify-content-md-end">
                                        @if($users && $users['status']== '1')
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
                        </div>
                    </div>
                </div>
                @endsection
