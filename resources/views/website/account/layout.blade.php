@extends('website.layout')

@section('modern', true)

@php
    $nav = [
        ['account.dashboard.index', 'fa-gauge', trans('website.dashboard')],
        ['account.orders.index', 'fa-box', trans('website.my_orders')],
        ['account.wishlist.index', 'fa-heart', trans('website.wishlist')],
        ['account.reviews.index', 'fa-star', trans('website.my_reviews')],
        ['account.profile.edit', 'fa-user-pen', trans('website.profile_title')],
    ];
@endphp

@section('content')
    <div class="sf-container">
        <nav class="sf-breadcrumb" aria-label="breadcrumb">
            <ul>
                <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
                <li><a href="{{ route('account.dashboard.index') }}">{{ trans('website.my_account') }}</a></li>
                @hasSection('account_title')<li>@yield('account_title')</li>@endif
            </ul>
        </nav>

        <div class="sf-account">
            <aside class="sf-account__nav">
                <div class="sf-account__user">
                    <span class="sf-account__avatar">{{ mb_substr(auth()->user()->first_name, 0, 1) }}</span>
                    <div>
                        <strong>{{ auth()->user()->full_name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </div>
                </div>
                <ul>
                    @foreach ($nav as [$route, $icon, $label])
                        <li><a href="{{ route($route) }}" class="{{ request()->routeIs(str_replace(['.index', '.edit'], '.*', $route)) ? 'is-active' : '' }}"><i class="fa-solid {{ $icon }} fa-fw"></i> {{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('logout') }}" class="text-danger"><i class="fa-solid fa-arrow-right-from-bracket fa-fw"></i> {{ trans('website.logout') }}</a></li>
                </ul>
            </aside>

            <section class="sf-account__body">
                @yield('account_content')
            </section>
        </div>
    </div>
@endsection
