@extends('website.layout')

@section('modern', true)
@section('title', trans('website.register_title'))

@section('content')
    @component('website.auth.partials.card', ['title' => trans('website.register_title'), 'subtitle' => trans('website.register_subtitle')])
        <form method="POST" action="{{ route('register.post') }}" novalidate>
            @csrf
            <div class="row g-2">
                <div class="col-6">@include('website.auth.partials.input', ['name' => 'first_name', 'label' => trans('website.first_name'), 'icon' => 'fa-user', 'attrs' => 'autocomplete=given-name required'])</div>
                <div class="col-6">@include('website.auth.partials.input', ['name' => 'last_name', 'label' => trans('website.last_name'), 'icon' => 'fa-user', 'attrs' => 'autocomplete=family-name required'])</div>
            </div>
            @include('website.auth.partials.input', ['name' => 'email', 'label' => trans('website.email'), 'type' => 'email', 'icon' => 'fa-envelope', 'attrs' => 'autocomplete=email required dir=ltr'])
            @include('website.auth.partials.input', ['name' => 'phone', 'label' => trans('website.phone'), 'type' => 'tel', 'icon' => 'fa-phone', 'attrs' => 'autocomplete=tel inputmode=numeric required dir=ltr placeholder=05xxxxxxxx'])
            @include('website.auth.partials.input', ['name' => 'floor', 'label' => trans('website.address_floor'), 'icon' => 'fa-location-dot', 'attrs' => 'autocomplete=street-address required'])
            <div class="row g-2">
                <div class="col-sm-6">@include('website.auth.partials.input', ['name' => 'password', 'label' => trans('website.password'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password required minlength=6'])</div>
                <div class="col-sm-6">@include('website.auth.partials.input', ['name' => 'password_confirmation', 'label' => trans('website.password_confirm'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password required'])</div>
            </div>

            <button type="submit" class="sf-btn sf-btn--dark sf-btn--block mt-2">{{ trans('website.register') }}</button>
        </form>

        <p class="sf-auth__alt">{{ trans('website.already_have_account') }} <a href="{{ route('login') }}">{{ trans('website.login') }}</a></p>
    @endcomponent
@endsection
