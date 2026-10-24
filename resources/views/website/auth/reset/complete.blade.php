@extends('website.layout')

@section('modern', true)
@section('title', trans('website.reset_title'))

@section('content')
    @component('website.auth.partials.card', ['title' => trans('website.reset_title')])
        <form method="POST" action="{{ route('reset.complete.post', [$user->email, $code]) }}" novalidate>
            @csrf
            @include('website.auth.partials.input', ['name' => 'new_password', 'label' => trans('website.new_password'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password required minlength=6 autofocus'])
            @include('website.auth.partials.input', ['name' => 'new_password_confirmation', 'label' => trans('website.new_password_confirm'), 'type' => 'password', 'icon' => 'fa-lock', 'attrs' => 'autocomplete=new-password required'])
            <button type="submit" class="sf-btn sf-btn--dark sf-btn--block">{{ trans('website.reset_save') }}</button>
        </form>
    @endcomponent
@endsection
