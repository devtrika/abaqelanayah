@extends('website.layout')

@section('modern', true)
@section('title', trans('website.compare'))

@php($products = $compare->products())

@section('content')
    <div class="sf-container pb-4">
        @include('website.partials.page-head', ['title' => trans('website.compare')])

        @if ($products->isEmpty())
            <div class="sf-empty"><i class="fa-solid fa-code-compare"></i><h2>{{ trans('website.compare_empty') }}</h2><a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary">{{ trans('website.start_shopping') }}</a></div>
        @else
            <div class="sf-compare">
                <table>
                    <tr>
                        <th></th>
                        @foreach ($products as $product)
                            <td class="sf-compare__product">
                                <form method="POST" action="{{ route('compare.destroy', $product->id) }}" class="sf-compare__remove" data-compare-remove>
                                    @csrf @method('DELETE')
                                    <button type="submit" aria-label="{{ trans('website.remove') }}"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                                <a href="{{ $product->url() }}"><img src="{{ $product->base_image->path ?: theme_asset('public/images/image-placeholder.png') }}" alt="" loading="lazy"></a>
                                <a href="{{ $product->url() }}" class="sf-compare__name">{{ $product->name }}</a>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th>{{ trans('website.price') }}</th>
                        @foreach ($products as $product)<td><strong>{{ $product->selling_price->convertToCurrentCurrency()->format() }}</strong></td>@endforeach
                    </tr>
                    <tr>
                        <th>{{ trans('website.availability') }}</th>
                        @foreach ($products as $product)
                            <td>{!! $product->isOutOfStock() ? '<span class="text-danger">' . e(trans('website.out_of_stock')) . '</span>' : '<span class="text-success">' . e(trans('website.in_stock')) . '</span>' !!}</td>
                        @endforeach
                    </tr>
                    @foreach ($compare->attributes() as $attribute)
                        <tr>
                            <th>{{ $attribute->name }}</th>
                            @foreach ($products as $product)
                                <td>{{ optional($product->attributes->firstWhere('name', $attribute->name))->values->implode('value', '، ') ?? '—' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <th></th>
                        @foreach ($products as $product)
                            <td>
                                @if ($product->isOutOfStock())
                                    <button class="sf-btn sf-btn--ghost sf-btn--sm" disabled>{{ trans('website.out_of_stock') }}</button>
                                @elseif ($product->options->isNotEmpty())
                                    <a href="{{ $product->url() }}" class="sf-btn sf-btn--ghost sf-btn--sm">{{ trans('website.choose_options') }}</a>
                                @else
                                    <button type="button" class="sf-btn sf-btn--primary sf-btn--sm" data-add-to-cart="{{ $product->id }}">{{ trans('website.add_to_cart') }}</button>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </table>
            </div>
        @endif
    </div>
@endsection
