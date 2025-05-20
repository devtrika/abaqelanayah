<footer class="footer-wrap">
    <div class="container">
        <div class="footer">
            <div class="footer-top">
                <div class="row">
                    <div class="col-lg-5 col-md-8">
                        <div class="contact-us">
                            <h4 class="title">{{ trans('storefront::layout.contact_us') }}</h4>

                            <ul class="list-inline contact-info">
                                @if (setting('store_phone'))
                                <li>
                                    <i class="las la-phone"></i>
                                    <span>{{ setting('store_phone') }}</span>
                                </li>
                                @endif

                                @if (setting('store_email'))
                                <li>
                                    <i class="las la-envelope"></i>
                                    <span>{{ setting('store_email') }}</span>
                                </li>
                                @endif

                                @if (setting('storefront_address'))
                                <li>
                                    <i class="las la-map"></i>
                                    <span>{{ setting('storefront_address') }}</span>
                                </li>
                                @endif
                            </ul>

                            @if (social_links()->isNotEmpty())
                            <ul class="list-inline social-links mt-4">
                                @foreach (social_links() as $icon => $socialLink)
                                <li>
                                    <a href="{{ $socialLink }}">
                                        <i class="{{ $icon }}"></i>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-5">
                        <div class="footer-links">
                            <h4 class="title">{{ trans('storefront::layout.my_account') }}</h4>

                            <ul class="list-inline">
                                <li>
                                    <a href="{{ route('account.dashboard.index') }}">
                                        {{ trans('storefront::account.pages.dashboard') }}
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('account.orders.index') }}">
                                        {{ trans('storefront::account.pages.my_orders') }}
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('account.reviews.index') }}">
                                        {{ trans('storefront::account.pages.my_reviews') }}
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('account.profile.edit') }}">
                                        {{ trans('storefront::account.pages.my_profile') }}
                                    </a>
                                </li>

                                @auth
                                <li>
                                    <a href="{{ route('logout') }}">
                                        {{ trans('storefront::account.pages.logout') }}
                                    </a>
                                </li>
                                @endauth
                            </ul>
                        </div>
                    </div>

                    @if ($footerMenuOne->isNotEmpty())
                    <div class="col-lg-3 col-md-5">
                        <div class="footer-links">
                            <h4 class="title">{{ setting('storefront_footer_menu_one_title') }}</h4>

                            <ul class="list-inline">
                                @foreach ($footerMenuOne as $menuItem)
                                <li>
                                    <a href="{{ $menuItem->url() }}" target="{{ $menuItem->target }}">
                                        {{ $menuItem->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    @if ($footerMenuTwo->isNotEmpty())
                    <div class="col-lg-7 col-md-5">
                        <div class="footer-links">
                            <h4 class="title">{{ setting('storefront_footer_menu_two_title') }}</h4>

                            <ul class="list-inline row">
                                @foreach ($footerMenuTwo as $menuItem)
                                <li class="col-sm-9">
                                    <a href="{{ $menuItem->url() }}" target="{{ $menuItem->target }}">
                                        {{ $menuItem->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    {{-- @if ($footerTags->isNotEmpty())
                        <div class="col-lg-4 col-md-7">
                            <div class="footer-links footer-tags">
                                <h4 class="title">{{ trans('storefront::layout.tags') }}</h4>

                    <ul class="list-inline">
                        @foreach ($footerTags as $footerTag)
                        <li>
                            <a href="{{ $footerTag->url() }}">
                                {{ $footerTag->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif --}}
        </div>
    </div>

    <div class="footer-bottom py-0">
        {{-- <div class="row align-items-center">
                    <div class="col-md-9 col-sm-18">
                        <div class="footer-text">
                            {!! $copyrightText !!}
                        </div>
                    </div>

       @if ($acceptedPaymentMethodsImage->exists)
                        <div class="col-md-9 col-sm-18">
                            <div class="footer-payment">
                <img src="{{ $acceptedPaymentMethodsImage->path }}" alt="accepted payment methods">
                            </di    v>
                        </div>
 @endif
     </div> --}}

<?php
$lang = Config::get('app.locale');
?>
<div class="row align-items-center">
    <div class="col-md-6 my-3">
        <div class="d-flex align-items-center justify-content-center justify-content-md-start">
<!--                            <span class="text-white mr-2">
               
                 {{trans('poweredByRights')}} 
            </span>-->
<!--            <div class="logo-image">
                <img src="/custom-theme/images/sharing-group-logo.png" alt="log image" class="mw-100">
            </div>-->
        </div>
    </div>
    <div class="col-md-6 my-3 order-3 order-md-2 text-center text-white">
        <p class="m-0">
            {{ trans('storefront::index.allrights') }}
        </p>
    </div>
    <div class="col-md-6 my-3  order-2 order-md-3">
        <ul class="nav justify-content-center justify-content-md-end">

            <?php $pages = Modules\Page\Entities\Page::whereNull('is_up')->orWhere('is_up', '0')->get(); ?>
            @foreach($pages as $page)
            <li class="nav-item"><a href="/{{$page['slug']}}" class="nav-link text-light">{{$page->translate($lang)['name']}}</a></li>
            @endforeach
                    <li class="nav-item"><a href="{{ route('contact.create') }}"  class="nav-link text-light" >{{ trans('storefront::contact.contact') }} </a></li>

        </ul>
    </div>
</div>
</div>
</div>
</div>

</footer>

    <style>
        .vald_txt {
    color: #F22613 !important;
    border-color: #F22613 !important;
}
    </style>
    <script>
function submitCreditCode(txt){
    var valid = 1;
    document.getElementById('spnmsgfail').innerHTML='';
    $( "#partnershipcode" ).css( "border", "1px solid red" );
    $( "#card_code" ).css( "border", "1px solid red" );
    var partnershipcode = document.getElementById("partnershipcode").value
    if(partnershipcode){
        $( "#partnershipcode" ).css( "border", "" );
        valid++;
    }
    var card_code = document.getElementById("card_code").value

    if(card_code && card_code.length >4){
        $( "#card_code" ).css( "border", "" );
        if(valid)
        valid ++;
    }
    if(valid == 1)
    return false;
if(txt)
return true;


$.ajax({
        url: "/submitcreditcode/"+partnershipcode+'/'+card_code,
        type: 'GET',
        success:function(res){
           if(res['status'] == '1')
           location.href='/';
           else
           document.getElementById('spnmsgfail').innerHTML=  res['message'];
          
        },
    error: function() { 
         console.log(data);
    }
       });

    
}
</script>