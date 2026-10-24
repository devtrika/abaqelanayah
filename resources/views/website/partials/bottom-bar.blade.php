{{-- Mobile bottom navigation (hidden from 992px up). Home is the raised button in the middle. --}}
<nav class="sf-bottombar" aria-label="{{ trans('website.menu') }}">
    <ul class="sf-bottombar__list">
        <li class="sf-bottombar__item">
            <button type="button" class="sf-bottombar__link {{ request()->routeIs('categories.*', 'products.index') ? 'is-active' : '' }}" data-sf-open="menu">
                <i class="fa-solid fa-grip"></i>
                <span>{{ trans('website.categories') }}</span>
            </button>
        </li>
        <li class="sf-bottombar__item">
            <button type="button" class="sf-bottombar__link {{ request()->routeIs('cart.index') ? 'is-active' : '' }}" data-sf-open="cart">
                <span class="sf-bottombar__icon">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="sf-badge-count" data-cart-count></span>
                </span>
                <span>{{ trans('website.cart') }}</span>
            </button>
        </li>
        <li class="sf-bottombar__item sf-bottombar__item--home">
            <a href="{{ route('home') }}" class="sf-bottombar__home {{ request()->routeIs('home') ? 'is-active' : '' }}" aria-label="{{ trans('website.home') }}">
                <span class="sf-bottombar__home-btn"><i class="fa-solid fa-house"></i></span>
                <span>{{ trans('website.home') }}</span>
            </a>
        </li>
        <li class="sf-bottombar__item">
            <a href="{{ route('account.wishlist.index') }}" class="sf-bottombar__link {{ request()->routeIs('account.wishlist.*') ? 'is-active' : '' }}">
                <span class="sf-bottombar__icon">
                    <i class="fa-regular fa-heart"></i>
                    <span class="sf-badge-count" data-wishlist-count></span>
                </span>
                <span>{{ trans('website.wishlist') }}</span>
            </a>
        </li>
        <li class="sf-bottombar__item">
            <a href="{{ auth()->check() ? route('account.dashboard.index') : route('login') }}"
               class="sf-bottombar__link {{ request()->routeIs('account.dashboard.*', 'account.orders.*', 'account.profile.*', 'login', 'register') ? 'is-active' : '' }}">
                <i class="fa-regular fa-circle-user"></i>
                <span>{{ trans('website.account') }}</span>
            </a>
        </li>
    </ul>
</nav>
