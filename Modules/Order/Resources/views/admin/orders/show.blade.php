@extends('admin::layout')

@component('admin::components.page.header')
@slot('title', trans('admin::resource.show', ['resource' => trans('order::orders.order')]))

<li><a href="{{ route('admin.orders.index') }}">{{ trans('order::orders.orders') }}</a></li>
<li class="active">{{ trans('admin::resource.show', ['resource' => trans('order::orders.order')]) }}</li>
@endcomponent

@section('content')
<div class="order-wrapper">
    @include('order::admin.orders.partials.order_and_account_information')
    @include('order::admin.orders.partials.address_information')
    <?php

    use Modules\Support\Money;

$status = \Modules\Brand\Entities\Status::where('prod_id', $order['id'])->orderby('id', 'DESC')->get();
    $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() / 1.15);
    $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() - ($order->sub_total->amount() / 1.15) );
    ?>
    @if(count($status)>0)
    <table class="table">
        <thead>
        <th>user</th>
        <th>{{ trans('order::orders.order_status') }}</th>
        <th>Date</th>

        </thead>
        <tbody>


            @foreach($status as $statu)
            <tr>
<?php $us = \Modules\User\Entities\User::where('id', $statu['user'])->first(); ?>
                <td>{{$us['first_name'] .' ' .$us['last_name']}}</td> 
                <td>{{ trans("order::statuses.".$statu->status) }}</td> 
                <td>{{$statu['created_at']}}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
    @include('order::admin.orders.partials.items_ordered')
    @include('order::admin.orders.partials.order_totals')
</div>
@endsection
