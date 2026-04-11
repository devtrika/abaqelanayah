@extends('public.layout')

@section('title', setting('store_tagline'))

@section('content')


@includeUnless(is_null($slider), 'public.home.sections.slider')

<div class="categories-section">
    <div class="swiper categories-slider">
        <div class="swiper-wrapper">
            <?php
            $categoriems = Modules\Category\Entities\Category::with('files')->where('is_active', '1')->whereNull('parent_id')->orderby('position')->get();
            ?>
            @foreach ($categoriems as $categorym)
            <div class="swiper-slide">
                <div class="category-img-wrapper">
                    <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                        <img src="{{ $categorym->logo->path }}" loading="lazy" alt="{{ $categorym->name }}" />
                    </a>
                </div>
                <a href="{{ route('categories.products.index', ['category' => $categorym->slug]) }}">
                    <p>{{ $categorym->name }}</p>
                </a>
            </div>

            @endforeach
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>




@endsection
