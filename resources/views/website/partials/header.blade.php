@php
    $locale = locale();
    $user = auth()->user();
    $isHome = request()->routeIs('home');
@endphp

<header class="sf-header">
    <div class="sf-topbar">
        <div class="sf-container">
            <div class="d-flex align-items-center gap-3">
                @if (setting('store_phone'))
                    <a href="tel:{{ setting('store_phone') }}"><i class="fa-solid fa-phone me-1"></i> <span dir="ltr">{{ setting('store_phone') }}</span></a>
                @endif
                @if (setting('store_email'))
                    <a href="mailto:{{ setting('store_email') }}" class="d-none d-md-inline"><i class="fa-regular fa-envelope me-1"></i> {{ setting('store_email') }}</a>
                @endif
            </div>
            <div class="sf-topbar__links">
                <a href="{{ route('contact.create') }}">{{ trans('website.contact') }}</a>
                @if (is_multilingual())
                    @foreach (supported_locales() as $code => $language)
                        @if ($code !== $locale)
                            <a href="{{ localized_url($code) }}" lang="{{ $code }}"><i class="fa-solid fa-globe me-1"></i>{{ $language['name'] }}</a>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="sf-container">
        <div class="sf-header__main">
            <button type="button" class="sf-icon-btn sf-mobile-only" data-sf-open="menu" aria-label="{{ trans('website.menu') }}">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="{{ route('home') }}" class="sf-header__logo" aria-label="{{ $storeName }}">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $storeName }}" width="160" height="52" fetchpriority="high">
                @else
                    <span class="sf-wordmark">{{ $storeName }}</span>
                @endif
            </a>

            @include('website.partials.search')

            <div class="sf-header__actions">
                @auth
                    <div class="dropdown sf-desktop-only">
                        <button type="button" class="sf-header__account border-0 bg-transparent" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-circle-user"></i>
                            <span>{{ $user->first_name }}</span>
                            <i class="fa-solid fa-chevron-down small"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end sf-dropdown">
                            <li><a class="dropdown-item" href="{{ route('account.dashboard.index') }}"><i class="fa-regular fa-user fa-fw"></i> {{ trans('website.my_account') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.orders.index') }}"><i class="fa-solid fa-box fa-fw"></i> {{ trans('website.my_orders') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.wishlist.index') }}"><i class="fa-regular fa-heart fa-fw"></i> {{ trans('website.wishlist') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i class="fa-solid fa-arrow-right-from-bracket fa-fw"></i> {{ trans('website.logout') }}</a></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="sf-header__account sf-desktop-only">
                        <i class="fa-regular fa-circle-user"></i>
                        <span>{{ trans('website.login') }}</span>
                    </a>
                @endauth

                <a href="{{ route('account.wishlist.index') }}" class="sf-icon-btn sf-desktop-only" aria-label="{{ trans('website.wishlist') }}">
                    <i class="fa-regular fa-heart"></i>
                    <span class="sf-badge-count" data-wishlist-count></span>
                </a>

                <button type="button" class="sf-icon-btn" data-sf-open="cart" aria-label="{{ trans('website.cart') }}">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="sf-badge-count" data-cart-count></span>
                </button>
            </div>
        </div>
    </div>

    <div class="sf-header__mobile-search">
        @include('website.partials.search', ['mobile' => true])
    </div>

    <nav class="sf-nav" aria-label="{{ trans('website.menu') }}">
        <div class="sf-container">
            <ul class="sf-nav__list">
                <li class="sf-nav__item dropdown sf-mega-wrap">
                    <button type="button" class="sf-nav__link sf-nav__cats-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="fa-solid fa-grip"></i>
                        {{ trans('website.all_categories') }}
                    </button>
                    <div class="dropdown-menu sf-mega">
                        @foreach ($categoryTree as $category)
                            <div class="sf-mega__group">
                                <a href="{{ $category->url() }}" class="sf-mega__group-title">
                                    @if ($category->logo->path)
                                        <img src="{{ $category->logo->path }}" alt="" loading="lazy" width="32" height="32">
                                    @endif
                                    {{ $category->name }}
                                </a>
                                @if ($category->items->where('is_active', true)->isNotEmpty())
                                    <ul class="sf-mega__sub">
                                        @foreach ($category->items->where('is_active', true) as $child)
                                            <li><a href="{{ $child->url() }}">{{ $child->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </li>
                <li><a href="{{ route('home') }}" class="sf-nav__link {{ $isHome ? 'is-active' : '' }}">{{ trans('website.home') }}</a></li>
                <li><a href="{{ route('products.index') }}" class="sf-nav__link {{ request()->routeIs('products.index') ? 'is-active' : '' }}">{{ trans('website.all_products') }}</a></li>
                @foreach ($categoryTree->take(5) as $category)
                    <li class="d-none d-xl-block"><a href="{{ $category->url() }}" class="sf-nav__link {{ request()->url() === $category->url() ? 'is-active' : '' }}">{{ $category->name }}</a></li>
                @endforeach
                <li><a href="{{ route('brands.index') }}" class="sf-nav__link {{ request()->routeIs('brands.*') ? 'is-active' : '' }}">{{ trans('website.brands') }}</a></li>
                @foreach ($navPages as $page)
                    <li><a href="{{ $page['url'] }}" class="sf-nav__link">{{ $page['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>
