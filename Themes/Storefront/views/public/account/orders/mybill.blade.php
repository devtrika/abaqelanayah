@extends('public.layout')

@section('title', trans('storefront::account.view_order.view_order'))



@section('content')
    <section class="order-details-wrap pb-5 col-lg-16 px-0 mx-auto">
        <div class="container">
            <div class="order-details-top">
                <div class="section-title d-flex flex-wrap justify-content-between align-items-center">
                    <h3 class="my-1">{{ trans('storefront::account.view_order.view_order') }}</h3>
                    <div class="order-actions">
                        <button class="btn font-weight-normal m-1 btn-primary" id="print-order-btn">{{ trans('order::orders.print') }}<i class="fa fa-print"></i></button>
    
                    </div>
                </div>

                <div class="row order-details-row">
                    @include('public.account.orders.show.order_information')
                    @include('public.account.orders.show.billing_address')
                    @include('public.account.orders.show.shipping_address')
                </div>
            </div>

            @include('public.account.orders.show.items_ordered')
            @include('public.account.orders.show.order_totals')
        </div>
        
    </section>
    
@endsection
