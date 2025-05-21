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

                        @endsection
