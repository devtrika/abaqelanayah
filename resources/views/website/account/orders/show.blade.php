@extends('website.layout')

@section('title', trans('storefront::account.view_order.view_order'))

{{-- @section('breadcrumb')
    <li><a href="{{ route('account.dashboard.index') }}">{{ trans('storefront::account.pages.my_account') }}</a></li>
    <li><a href="{{ route('account.orders.index') }}">{{ trans('storefront::account.pages.my_orders') }}</a></li>
    <li class="active">{{ trans('storefront::account.orders.view_order') }}</li>
@endsection --}}

@section('content')
    <section class="order-details-wrap pb-5 col-lg-16 px-0 mx-auto">
        <div class="container">
            <div class="order-details-top">
                <div class="section-title d-flex flex-wrap justify-content-between align-items-center">
                    <h3 class="my-1">{{ trans('storefront::account.view_order.view_order') }}</h3>
                    <div class="order-actions">
                        <button class="btn font-weight-normal m-1 btn-primary" id="print-bill-btn">{{ trans('order::print.invoice') }}</button>
                        <button class="btn font-weight-normal m-1 btn-primary" id="print-order-btn">Print Order</button>
    @if(!($order->status == 'completed' || $order->status == 'refunded'|| $order->status == 'refunded' || $order->status =='refundrequest'))

<a href="/refundorderrequest/{{$order['id']}}" class="btn font-weight-normal m-1 btn-danger" style="color: white">
    {{ trans('order::print.refundorderrequest') }} 
   </a>
      @endif
                    </div>
                </div>

                <div class="row order-details-row">
                    @include('website.account.orders.show.order_information')
                    @include('website.account.orders.show.billing_address')
                    @include('website.account.orders.show.shipping_address')
                </div>
            </div>

            @include('website.account.orders.show.items_ordered')
            @include('website.account.orders.show.order_totals')
        </div>
        
        <div class="text-center mt-3"><a class="btn btn-primary back-btn" href="{{url('account/orders')}}"><i class="las la-chevron-circle-left rotate-180"></i> {{ trans('storefront::compare.go_back') }}</a></div>

    </section>
    
@endsection
