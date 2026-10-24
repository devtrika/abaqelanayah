@extends('website.layout')

@section('modern', true)
@section('title', trans('website.brands'))

@section('content')
    <div class="sf-container pb-4">
        @include('website.partials.page-head', ['title' => trans('website.brands')])

        @if ($brands->isNotEmpty())
            <div class="sf-brands">
                @foreach ($brands as $brand)
                    <a href="{{ $brand->url() }}" class="sf-brand">
                        <span class="sf-brand__logo">
                            @if ($brand->logo->exists)
                                <img src="{{ $brand->logo->path }}" alt="{{ $brand->name }}" loading="lazy">
                            @else
                                <span class="sf-brand__initial">{{ mb_substr($brand->name, 0, 1) }}</span>
                            @endif
                        </span>
                        <span class="sf-brand__name">{{ $brand->name }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="sf-empty"><i class="fa-solid fa-tags"></i><h2>{{ trans('website.no_brands') }}</h2></div>
        @endif
    </div>
@endsection
