<div class="sf-overlay"></div>

{{-- Menu drawer (mobile) --}}
<aside id="sf-drawer-menu" class="sf-drawer sf-drawer--start" aria-hidden="true" aria-label="{{ trans('website.menu') }}">
    <div class="sf-drawer__head">
        <h2 class="sf-drawer__title">{{ trans('website.menu') }}</h2>
        <button type="button" class="sf-icon-btn" data-sf-close aria-label="{{ trans('website.close') }}"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="sf-drawer__body">
        <a href="{{ auth()->check() ? route('account.dashboard.index') : route('login') }}" class="sf-menu-user">
            <i class="fa-regular fa-circle-user"></i>
            <div>
                @auth
                    <strong>{{ trans('website.welcome') }}، {{ auth()->user()->first_name }}</strong>
                    <small>{{ trans('website.my_account') }}</small>
                @else
                    <strong>{{ trans('website.login') }}</strong>
                    <small>{{ trans('website.welcome_guest') }}</small>
                @endauth
            </div>
        </a>

        <div class="sf-menu-section">
            <div class="sf-menu-section__title">{{ trans('website.shop_by_category') }}</div>
            @foreach ($categoryTree as $category)
                @php($children = $category->items->where('is_active', true))
                @if ($children->isNotEmpty())
                    <button type="button" class="sf-menu-link" data-bs-toggle="collapse" data-bs-target="#sf-menu-cat-{{ $category->id }}" aria-expanded="false">
                        @if ($category->logo->path)
                            <img src="{{ $category->logo->path }}" alt="" loading="lazy">
                        @endif
                        {{ $category->name }}
                        <i class="fa-solid fa-chevron-down sf-chevron"></i>
                    </button>
                    <div class="collapse sf-menu-sub" id="sf-menu-cat-{{ $category->id }}">
                        <a href="{{ $category->url() }}"><strong>{{ trans('website.view_all') }}</strong></a>
                        @foreach ($children as $child)
                            <a href="{{ $child->url() }}">{{ $child->name }}</a>
                        @endforeach
                    </div>
                @else
                    <a href="{{ $category->url() }}" class="sf-menu-link">
                        @if ($category->logo->path)
                            <img src="{{ $category->logo->path }}" alt="" loading="lazy">
                        @endif
                        {{ $category->name }}
                    </a>
                @endif
            @endforeach
        </div>

        <div class="sf-menu-section">
            <a href="{{ route('products.index') }}" class="sf-menu-link"><i class="fa-solid fa-store fa-fw"></i> {{ trans('website.all_products') }}</a>
            <a href="{{ route('brands.index') }}" class="sf-menu-link"><i class="fa-solid fa-tags fa-fw"></i> {{ trans('website.brands') }}</a>
            @foreach (collect($navPages)->toBase()->merge(collect($footerPages)->toBase()) as $page)
                <a href="{{ $page['url'] }}" class="sf-menu-link"><i class="fa-regular fa-file-lines fa-fw"></i> {{ $page['name'] }}</a>
            @endforeach
            <a href="{{ route('contact.create') }}" class="sf-menu-link"><i class="fa-regular fa-envelope fa-fw"></i> {{ trans('website.contact') }}</a>
            @auth
                <a href="{{ route('logout') }}" class="sf-menu-link text-danger"><i class="fa-solid fa-arrow-right-from-bracket fa-fw"></i> {{ trans('website.logout') }}</a>
            @endauth
        </div>

        @if (is_multilingual())
            <div class="sf-menu-section__title">{{ trans('website.language') }}</div>
            <div class="sf-lang-switch">
                @foreach (supported_locales() as $code => $language)
                    <a href="{{ localized_url($code) }}" class="{{ $code === locale() ? 'is-active' : '' }}" lang="{{ $code }}">{{ $language['name'] }}</a>
                @endforeach
            </div>
        @endif
    </div>
</aside>

{{-- Cart drawer --}}
<aside id="sf-drawer-cart" class="sf-drawer sf-drawer--end" aria-hidden="true" aria-label="{{ trans('website.my_cart') }}">
    <div class="sf-drawer__head">
        <h2 class="sf-drawer__title">{{ trans('website.my_cart') }} <span class="text-muted fs-6">(<span data-cart-count-inline>{{ $cart->quantity() }}</span>)</span></h2>
        <button type="button" class="sf-icon-btn" data-sf-close aria-label="{{ trans('website.close') }}"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="sf-drawer__body">
        <div class="sf-cart-empty">
            <i class="fa-solid fa-bag-shopping"></i>
            <strong class="text-dark fs-5">{{ trans('website.cart_empty') }}</strong>
            <span>{{ trans('website.cart_empty_hint') }}</span>
            <a href="{{ route('products.index') }}" class="sf-btn sf-btn--primary mt-2">{{ trans('website.start_shopping') }}</a>
        </div>
        <div id="sf-cart-items"></div>
    </div>

    <div class="sf-drawer__foot">
        <div class="sf-cart-total">
            <span>{{ trans('website.subtotal') }}</span>
            <strong id="sf-cart-subtotal"></strong>
        </div>
        <div class="sf-cart-actions">
            <a href="{{ route('cart.index') }}" class="sf-btn sf-btn--ghost">{{ trans('website.view_cart') }}</a>
            <a href="{{ route('checkout.create') }}" class="sf-btn sf-btn--dark">{{ trans('website.checkout') }}</a>
        </div>
    </div>
</aside>
