@extends('website.account.layout')

@section('title', trans('website.profile_title'))
@section('account_title', trans('website.profile_title'))

@section('account_content')
    <form method="POST" action="{{ route('account.profile.update') }}" class="sf-card-box" novalidate>
        @csrf
        @method('PUT')

        <div class="sf-card-box__head"><h1>{{ trans('website.personal_info') }}</h1></div>

        <div class="row g-3">
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'first_name', 'label' => trans('website.first_name'), 'icon' => 'fa-user', 'value' => $account->first_name, 'attrs' => 'required autocomplete=given-name'])</div>
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'last_name', 'label' => trans('website.last_name'), 'icon' => 'fa-user', 'value' => $account->last_name, 'attrs' => 'required autocomplete=family-name'])</div>
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'email', 'label' => trans('website.email'), 'type' => 'email', 'icon' => 'fa-envelope', 'value' => $account->email, 'attrs' => 'required autocomplete=email dir=ltr'])</div>
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'phone', 'label' => trans('website.phone'), 'type' => 'tel', 'icon' => 'fa-phone', 'value' => $account->phone, 'attrs' => 'autocomplete=tel inputmode=numeric dir=ltr'])</div>
            <div class="col-12">@include('website.auth.partials.input', ['name' => 'floor', 'label' => trans('website.address_floor'), 'icon' => 'fa-location-dot', 'value' => $account->floor, 'attrs' => 'required autocomplete=street-address'])</div>
        </div>

        <h2 class="sf-subtitle">{{ trans('website.change_password') }}</h2>
        <p class="text-muted small mt-n2">{{ trans('website.change_password_hint') }}</p>
        <div class="row g-3">
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'password', 'label' => trans('website.new_password'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password minlength=6'])</div>
            <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'password_confirmation', 'label' => trans('website.new_password_confirm'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password'])</div>
        </div>

        <button type="submit" class="sf-btn sf-btn--dark mt-2">{{ trans('website.save_changes') }}</button>
    </form>
@endsection
