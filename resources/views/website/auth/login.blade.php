@extends('website.layout')

@section('modern', true)
@section('title', trans('website.login_title'))

@section('content')
    @component('website.auth.partials.card', ['title' => trans('website.login_title'), 'subtitle' => trans('website.login_subtitle')])
        <form method="POST" action="{{ route('login.post') }}" novalidate>
            @csrf
            @include('website.auth.partials.input', ['name' => 'email', 'label' => trans('website.email'), 'type' => 'email', 'icon' => 'fa-envelope', 'attrs' => 'autocomplete=email required autofocus dir=ltr'])
            @include('website.auth.partials.input', ['name' => 'password', 'label' => trans('website.password'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=current-password required'])

            <div class="sf-auth__row">
                <label class="sf-check"><input type="checkbox" name="remember_me" value="1" @checked(old('remember_me'))> <span>{{ trans('website.remember_me') }}</span></label>
                <a href="{{ route('reset') }}" class="sf-auth__link">{{ trans('website.forgot_password') }}</a>
            </div>

            <button type="submit" class="sf-btn sf-btn--dark sf-btn--block">{{ trans('website.login') }}</button>
        </form>

        @include('website.auth.partials.social_login')

        <p class="sf-auth__alt">{{ trans('website.no_account') }} <a href="{{ route('register') }}">{{ trans('website.register') }}</a></p>
    @endcomponent
@endsection
