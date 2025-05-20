@extends('public.layout')

@section('title', trans('user::auth.login'))

@section('content')
    <!-- <section class="form-wrap login-wrap">
        <div class="container">
            <div class="form-wrap-inner login-wrap-inner">
                <h2>{{ trans('user::auth.login') }}</h2>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">{{ trans('user::auth.email') }}<span>*</span></label>
                        <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control">

                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">{{ trans('user::auth.password') }}<span>*</span></label>
                        <input type="password" name="password" id="password" class="form-control">

                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check remember-me">
                        <input type="hidden" name="remember_me" value="0">
                        <input type="checkbox" name="remember_me" value="1" id="remember" {{ old('remember_me', false) ? 'checked' : '' }}>
                        <label for="remember" class="form-check-label">{{ trans('user::auth.remember_me') }}</label>
                    </div>

                    <a href="{{ route('reset') }}" class="forgot-password">
                        {{ trans('user::auth.forgot_password') }}
                    </a>

                    <button type="submit" class="btn btn-primary btn-sign-in" data-loading>
                        {{ trans('user::auth.sign_in') }}
                    </button>
                </form>

                @include('public.auth.partials.social_login')

                <span class="have-an-account">
                    {{ trans('user::auth.dont_have_an_account') }}
                </span>

                <a href="{{ route('register') }}" class="btn btn-default btn-create-account">
                    {{ trans('user::auth.create_account') }}
                </a>
            </div>
        </div>
    </section> -->
    
    <section class="form-wrap login-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
        <div class="container">
            <div class="form-wrap-inner login-wrap-inner card py-3">
                <h2 class="text-left mb-2">{{ trans('user::auth.login') }}</h2>
                <p class="text-muted mb-4">{{ trans('user::auth.registerforofferss') }}</p>

                <form method="POST" action="{{ route('login.post') }}" class="validated-form mt-1" id="login-form">
                    @csrf

                    <div class="form-group floating-input">
                        <input type="email" name="email" value="{{ old('email') }}" id="email" class="form-control" placeholder=" ">
                        <label for="email">{{ trans('user::auth.email') }}<span>*</span></label>

                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group floating-input">
                        <input type="password" name="password" id="password" class="form-control" placeholder=" ">
                        <label for="password">{{ trans('user::auth.password') }}<span>*</span></label>

                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check black-color remember-me float-left">
                        <input type="hidden" name="remember_me" value="0">
                        <input type="checkbox" name="remember_me" value="1" id="remember" {{ old('remember_me', false) ? 'checked' : '' }}>
                        <label for="remember" class="form-check-label">{{ trans('user::auth.remember_me') }}</label>
                    </div>

                    <a href="{{ route('reset') }}" class="gray-link float-right">
                        <u>{{ trans('user::auth.forgot_password') }}</u>
                    </a>

                    <div class="clearfix"></div>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-outline-black rounded px-5 mb-3">
                            {{ trans('user::auth.sign_in') }}
                        </button>
                        <br>

                        <div>
                            <a href="{{ route('register') }}" class="gray-link mx-2">
                                <u>{{ trans('user::auth.create_account') }}</u>
                            </a>

                            @if(is_rtl())
                            <span class="mx-1"></span>
                            <a href="#" class="gray-link mx-2 text-nowrap" data-toggle="modal" data-target="#visitor-signin-modal">
                                <u>تصفح كزائر</u>
                            </a>
                            @else
                            <a href="#" class="gray-link mx-2 text-nowrap" data-toggle="modal" data-target="#visitor-signin-modal">
                                <u>CONTINUE AS A VISITOR</u>
                            </a>
                            @endif
                        </div>
                    </div>
                </form>

                @include('public.auth.partials.social_login')
            </div>
        </div>
    </section>
@endsection
