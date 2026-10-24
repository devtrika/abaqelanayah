@extends('website.layout')

@section('modern', true)
@section('title', trans('website.reset_title'))

@section('content')
    @component('website.auth.partials.card', ['title' => trans('website.reset_title'), 'subtitle' => trans('website.reset_subtitle')])
        <form method="POST" action="{{ route('reset.post') }}" novalidate>
            @csrf
            @include('website.auth.partials.input', ['name' => 'email', 'label' => trans('website.email'), 'type' => 'email', 'icon' => 'fa-envelope', 'attrs' => 'autocomplete=email required autofocus dir=ltr'])
            <button type="submit" class="sf-btn sf-btn--dark sf-btn--block">{{ trans('website.reset_send') }}</button>
        </form>

        <p class="sf-auth__alt"><a href="{{ route('login') }}"><i class="fa-solid fa-arrow-{{ is_rtl() ? 'right' : 'left' }}"></i> {{ trans('website.back_to_login') }}</a></p>
    @endcomponent
@endsection
