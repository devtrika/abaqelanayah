<!-- sign-in-alert Modal -->
<div class="modal fade" id="sign-in-alert-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <div class="text-right"><a href="#" class="text-dark h3 m-0" data-dismiss="modal"><i
                            class="las la-times-circle"></i></a></div>
                <div class="text-center">
                    <img src="/custom-theme/images/offer.svg" width="80" alt="offer image">
                    <?php
                    $lang = Config::get('app.locale');
                    ?>
                    <h3 class="mt-3 mb-4 pb-2 font-weight-normal">{{$lang =='en'?'To get offers and discounts, please login':'للحصول علي العروض والخصومات عليك بتسجيل الدخول'}}</h3>
                    <button type="submit" class="btn btn-black rounded px-3 mx-2 mb-3" data-dismiss="modal"
                            data-toggle="modal" data-target="#signin-modal">{{ trans('user::auth.sign_in') }}</button>
                    <!--                    <button type="submit" class="btn btn-outline-black rounded px-3 mx-2 mb-3" data-dismiss="modal"
                                            data-toggle="modal" data-target="#visitor-signin-modal">{{$lang =='en'?'continue as visitor':'تصفح كزائر'}}</button>-->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end sign-in-alert Modal -->
@if(!auth()->check()
<!-- signin Modal -->
<div class="modal fade" id="signin-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <div class="text-right"><a href="#" class="text-dark h3 m-0" data-dismiss="modal"><i
                            class="las la-times-circle"></i></a></div>
                <div class="form-wrap login-wrap flex-grow-1 m-0 d-flex align-items-center bg-white">
                    <div class="container">
                        <div class="form-wrap-inner w-auto login-wrap-inner p-0">
                            <h2 class="text-left mb-2">{{ trans('user::auth.login') }}</h2>
                            <p class="text-muted mb-4">{{ trans('user::auth.registerforofferss') }}</p>

                            <form method="POST" action="{{ route('login.post') }}" class="validated-form mt-1"
                                  id="login-form">
                                @csrf
                                <input type="hidden" name="popup" value="popup">
                                <div class="form-group floating-input">
                                    <input type="email" name="email" value="{{ old('email') }}" id="email"
                                           class="form-control" placeholder=" ">
                                    <label for="email">{{ trans('user::auth.email') }}<span>*</span></label>

                                    @error('email')
                                    <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group floating-input">
                                    <input type="password" name="password" id="password" class="form-control"
                                           placeholder=" ">
                                    <label for="password">{{ trans('user::auth.password') }}<span>*</span></label>

                                    @error('password')
                                    <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-check black-color remember-me float-left">
                                    <input type="hidden" name="remember_me" value="0">
                                    <input type="checkbox" name="remember_me" value="1" id="remember"
                                           {{ old('remember_me', false) ? 'checked' : '' }}>
                                    <label for="remember"
                                           class="form-check-label">{{ trans('user::auth.remember_me') }}</label>
                                </div>

                                <a href="{{ route('reset') }}" class="gray-link float-right">
                                    <u>{{ trans('user::auth.forgot_password') }}</u>
                                </a>

                                <div class="clearfix"></div>

                                <div class="text-center mt-3">
                                    <button type="submit"  class="btn btn-outline-black rounded px-5 mb-3">
                                        {{ trans('user::auth.sign_in') }}
                                    </button>
                                    <br>
                                    <a href="{{ route('register') }}" class="gray-link">
                                        <u>{{ trans('user::auth.create_account') }}</u>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end signin Modal -->
@endif
@if(!auth()->check()
<!-- visitor-signin Modal -->
<div class="modal fade" id="visitor-signin-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <div class="text-right"><a href="#" class="text-dark h3 m-0" data-dismiss="modal"><i
                            class="las la-times-circle"></i></a></div>
                <div class="form-wrap login-wrap flex-grow-1 m-0 d-flex align-items-center bg-white">
                    <div class="container">
                        <div class="form-wrap-inner w-auto login-wrap-inner p-0">
                            <h2 class="text-left mb-2">{{ trans('user::auth.login') }}</h2>
                            <p class="text-muted mb-4">{{ trans('user::auth.registerforofferss') }}</p>
                            <?php $brands = \Modules\Brand\Entities\Brand::where('is_active', '1')->get(); ?>
                            <form class="validated-form mt-1" id="visitor-login-form">
                                <div class="form-group floating-input">
                                    <select name="partnership" onchange="submitCreditCode('valid')" id="partnershipcode" class="form-control custom-select">
                                        <option  value="">{{$lang == 'ar'?'اختر الشريك':'Choose Partner'}}</option>
                                        @foreach($brands as $brand)

                                        <option  value="{{$brand['id']}}">{{$brand['name']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="email">{{ trans('user::auth.partner_name') }}</label>
                                </div>

                                <div class="form-group floating-input">
                                    <input onkeyup="submitCreditCode('valid')" type="text" name="card_code" id="card_code" class="form-control">
                                    <label for="card_code">
                                        {{ trans('user::auth.signvisitortxt') }}
                                    </label>
                                    <span style="color:red" id="spnmsgfail"></span>

                                </div>
                                <div class="text-center mt-3">
                                    <a onclick="submitCreditCode()" class="btn btn-outline-black rounded px-5 mb-3">
                                        {{ trans('user::auth.sign_in') }}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end visitor-signin Modal -->
@endif