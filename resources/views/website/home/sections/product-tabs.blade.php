{{--
    A home section with product tabs.
    $tabs: collection of ['key', 'title', 'products'] from HomePageComposer::productSection().
    $grid: render a grid instead of a horizontal rail.
    $title: optional section heading.
--}}
@if ($tabs->isNotEmpty())
    <section class="sf-section" data-sf-tabs>
        <div class="sf-section__head">
            <h2 class="sf-section__title">{{ ($title ?? null) ?: $tabs->first()['title'] }}</h2>
            <a href="{{ route('products.index') }}" class="sf-section__more" aria-label="{{ trans('website.view_all_in', ['section' => ($title ?? null) ?: $tabs->first()['title']]) }}">{{ trans('website.view_all') }} <i class="fa-solid fa-arrow-{{ is_rtl() ? 'left' : 'right' }}"></i></a>
        </div>

        @if ($tabs->count() > 1)
            <div class="sf-tabs" role="tablist">
                @foreach ($tabs as $tab)
                    <button
                        type="button"
                        role="tab"
                        class="sf-tab {{ $loop->first ? 'is-active' : '' }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        data-sf-tab="{{ $tab['key'] }}"
                    >{{ $tab['title'] }}</button>
                @endforeach
            </div>
        @endif

        @foreach ($tabs as $tab)
            <div role="tabpanel" data-sf-pane="{{ $tab['key'] }}" @unless ($loop->first) hidden @endunless>
                @if (! empty($grid))
                    <div class="sf-grid">
                        @foreach ($tab['products']->take(10) as $product)
                            @include('website.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    @include('website.partials.product-rail', ['products' => $tab['products']])
                @endif
            </div>
        @endforeach
    </section>
@endif
