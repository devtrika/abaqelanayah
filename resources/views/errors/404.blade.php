@extends('website.layout')

@section('modern', true)
@section('title', trans('website.not_found'))

@section('content')
    <div class="sf-container">
        <section class="sf-done">
            <div class="sf-done__icon" style="background: var(--sf-surface)"><span class="fw-bold fs-4">404</span></div>
            <h1>{{ trans('website.not_found') }}</h1>
            <p>{{ trans('website.not_found_hint') }}</p>
            <div class="sf-done__actions mt-3">
                <a href="{{ route('home') }}" class="sf-btn sf-btn--primary">{{ trans('website.back_home') }}</a>
                <a href="{{ route('products.index') }}" class="sf-btn sf-btn--ghost">{{ trans('website.all_products') }}</a>
            </div>
        </section>
    </div>
@endsection
