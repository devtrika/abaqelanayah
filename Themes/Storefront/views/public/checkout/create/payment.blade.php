<div class="payment-method" v-cloak>
    <h4 class="title">{{ trans('storefront::checkout.payment_method') }}</h4>
    <input type="hidden" id="secret_orderid" >
 <?php $lang = App::getLocale(); ?>
    <div class="payment-method-form">
        <div class="form-group">
                @if(setting('knet_enabled'))
                    <div class="form-group radio">
                        <input type="radio" 
                                name="form.payment_method"
                    v-model="form.payment_method"
                               value="knet"  id="knet"  checked="checked"  >
                        <label for="knet">  
                            @if($lang != 'en')
                          (Apple Pay)  الدفع عن طريق بطاقة الائتمان
                            @else
                           
                        Pay by credit card (Apple Pay)

                        @endif
                        </label>
                    </div>

                    <p>(Apple Pay ,VISA/MASTER,Sadad,Benefit,Debit Cards UAE,Qatar Debit Cards)</p>
               @endif
<!--               <div class="form-group radio">
                        <input type="radio" 
                                name="form.payment_method"
                    v-model="form.payment_method"
                               value="nbk"  id="nbk"  checked="checked"  >
                        <label for="nbk">  
                           @if($lang != 'en')
                            البنك الكويتي الوطني
                            @else
                           
                        NBK BANK

                        @endif
                        </label>
                    </div>-->
               <div class="form-radio"  id="formpayment"  v-for="(gateway, name) in gateways">
          
            
                <input 
                    type="radio"
                    name="form.payment_method"
                    v-model="form.payment_method"
                    :value="name"
                    :id="name"
                    
                >

                <label :for="name" v-text="gateway.label"></label>
                <span class="helper-text" v-text="gateway.description"></span></div>
                
          @if(!setting('knet_enabled'))
            <span class="error-message" v-if="hasNoPaymentMethod">
                {{ trans('storefront::checkout.no_payment_method') }}
            </span>
           @endif
        </div>
    </div>
</div>

<div id="stripe-card-element" v-show="form.payment_method === 'stripe'" v-cloak>
    {{-- A Stripe Element will be mounted here dynamically. --}}
</div>

<span class="error-message" v-if="stripeError" v-text="stripeError"></span>

<div class="payment-instructions" v-if="shouldShowPaymentInstructions" v-cloak>
    <h4 class="title">{{ trans('storefront::checkout.payment_instructions') }}</h4>

    <p v-html="paymentInstructions"></p>
</div>
