@extends('website.layout')

@section('modern', true)
@section('title', trans('website.about_title'))

@section('content')
    <div class="sf-container pb-4">
        @include('website.partials.page-head', ['title' => trans('website.about_title')])

        <section class="sf-about">
            <div class="sf-about__hero">
                <i class="fa-solid fa-spa"></i>
                <p>{{ trans('website.about_lead') }}</p>
            </div>
            <div class="sf-about__grid">
                <div class="sf-card-box"><h2><i class="fa-solid fa-bullseye"></i> {{ trans('website.about_mission') }}</h2><p>{{ trans('website.about_mission_text') }}</p></div>
                <div class="sf-card-box"><h2><i class="fa-solid fa-handshake"></i> {{ trans('website.about_promise') }}</h2><p>{{ trans('website.about_promise_text') }}</p></div>
            </div>
            <div class="sf-features mt-3">
                <div class="sf-feature"><i class="fa-solid fa-truck-fast"></i><div><strong>{{ trans('website.feature_shipping') }}</strong><span>{{ trans('website.feature_shipping_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-certificate"></i><div><strong>{{ trans('website.feature_original') }}</strong><span>{{ trans('website.feature_original_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-shield-halved"></i><div><strong>{{ trans('website.feature_payment') }}</strong><span>{{ trans('website.feature_payment_hint') }}</span></div></div>
                <div class="sf-feature"><i class="fa-solid fa-headset"></i><div><strong>{{ trans('website.feature_support') }}</strong><span>{{ trans('website.feature_support_hint') }}</span></div></div>
            </div>
        </section>
    </div>
@endsection
