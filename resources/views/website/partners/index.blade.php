@extends('website.layout')

@section('title', 'Partners')

@section('content')
    <section class="partners-page">
        <div class="intro-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 mt-4">
                        <div class="intro-image">
                            <img src="/custom-theme/images/bundles/3.png" alt="partners image" class="mw-100">
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="intro-text">
                            <h2 class="heading-lg mb-4">{{ trans('storefront::index.ourpartnersinelearning') }}</h2>
                            <h5 class="text-content">{!! trans('storefront::index.ourpartnersinelearningdesc') !!}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container p-0">
            <div class="partners">
                <div class="container">
                    <div class="row justify-content-xl-center">
                    @php
                        $lang = Config::get('app.locale');
                    @endphp
                    @foreach ($brands as $brand)
                        <!-- partner card -->
                            <div class="col-9 col-md-6 col-xl-4 m-b-30">
                                <div class="partner-card text-center py-3 px-2 h-100">
                                    <h5 class="partner-name mb-2"><a href="/bundles/{{$brand['slug']}}"
                                                                     class="text-dark">{{$brand->translate($lang)->name ?? ''}}
                                        </a></h5>
                                    @if ($brand->logo->exists)
                                        <a href="/bundles/{{$brand['slug']}}" class="partner-image mx-auto">
                                            <img src="{{ $brand->logo->path }}" alt="partner-image" class="mw-100">
                                        </a>
                                    @else
                                        <a href="/bundles/{{$brand['slug']}}" class="partner-image mx-auto">
                                            <img
                                                    src="{{ asset('themes/storefront/public/images/image-placeholder.png') }}"
                                                    alt="partner-image" class="mw-100">
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <!-- partner card -->
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
