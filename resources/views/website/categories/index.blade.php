@extends('website.layout')

@section('modern', true)
@section('title', trans('website.all_categories'))

@section('content')
    <div class="sf-container pb-4">
        @include('website.partials.page-head', ['title' => trans('website.all_categories')])

        @php($active = $categories->where('is_active', true))
        @if ($active->isNotEmpty())
            <div class="sf-catcards">
                @foreach ($active as $category)
                    <div class="sf-catcard">
                        <a href="{{ $category->url() }}" class="sf-catcard__head">
                            <span class="sf-cat__img">
                                @if ($category->logo->path)
                                    <img src="{{ $category->logo->path }}" alt="" loading="lazy">
                                @endif
                            </span>
                            <span>
                                <strong>{{ $category->name }}</strong>
                                <small>{{ trans('website.products_in', ['name' => $category->name]) }} <i class="fa-solid fa-arrow-{{ is_rtl() ? 'left' : 'right' }}"></i></small>
                            </span>
                        </a>
                        @php($children = $category->items->where('is_active', true))
                        @if ($children->isNotEmpty())
                            <div class="sf-catcard__subs">
                                @foreach ($children as $child)
                                    <a href="{{ $child->url() }}" class="sf-chip">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="sf-empty"><i class="fa-solid fa-grip"></i><h2>{{ trans('website.no_categories') }}</h2></div>
        @endif
    </div>
@endsection
