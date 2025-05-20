@extends('public.layout')

@section('title', trans('storefront::checkout.checkout'))

@section('content')
<checkout-create
    :gateways="{{ $gateways }}"
    :countries="{{ json_encode($countries) }}"
    inline-template
    >
    <section class="checkout-wrap pb-5">
        <div class="container">
            @include('public.cart.index.steps')

            <form @submit.prevent="placeOrder" @input="errors.clear($event.target.name)">
                <div class="checkout">
                    <div class="checkout-inner">
                        <div class="checkout-left">
                            <div class="checkout-form">
                                @include('public.checkout.create.form.account_details')
                                @include('public.checkout.create.form.billing_details')
                                @include('public.checkout.create.form.shipping_details')
                                @include('public.checkout.create.form.order_note')
                            </div>
                        </div>

                        <div class="checkout-right">
                            @include('public.checkout.create.payment')
                        @include('public.checkout.create.coupon') 
                        </div>
                    </div>

                    @include('public.checkout.create.order_summary')
                </div>
            </form>
        </div>
    </section>
</checkout-create>
@endsection

@push('pre-scripts')
@if (setting('paypal_enabled'))
<script src="https://www.paypal.com/sdk/js?client-id={{ setting('paypal_client_id') }}&currency={{ setting('default_currency') }}&disable-funding=credit,card,venmo,sepa,bancontact,eps,giropay,ideal,mybank,p24,p24"></script>
@endif

@if (setting('stripe_enabled'))
<script src="https://js.stripe.com/v3/"></script>
@endif

@if (setting('razorpay_enabled'))
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif
@endpush
@push('scripts')
<script>
$(document).ready(function () {
    changecity();
    changeshippingcity();
//document.getElementById('knet').checked=true
});

function changecity() {
    var city = document.getElementById('billing-city').value;

    var city = document.getElementById('billing-city').value;
    var $options = $('#billing-region')
            .val('')
            .find('option')
            .remove();
    $("#billing-region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));
    @if(Auth::check())
    $("#billing-region").val('{!! Auth::user()["region"] !!}');
@endif

}
function changeshippingcity() {
    var city = document.getElementById('shipping-city').value;
    var $options = $('#shipping-region')
            .val('')
            .find('option')
            .remove();
    $("#shipping-region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));
    
      @if(Auth::check())
    $("#shipping-region").val('{!! Auth::user()["region"] !!}');
@endif
}
</script>
@endpush