<footer class="sf-footer">
    <div class="sf-container">
        <div class="sf-footer__top">
            <div>
                <a href="{{ route('home') }}" class="sf-footer__logo">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="{{ $storeName }}" loading="lazy">
                    @else
                        <span class="sf-wordmark sf-wordmark--light">{{ $storeName }}</span>
                    @endif
                </a>
                <p class="sf-footer__about">{{ trans('website.store_about') }}</p>

                @if (social_links()->isNotEmpty())
                    <div class="sf-social">
                        @foreach (social_links() as $icon => $link)
                            @php($brand = preg_replace('/^.*la-|^.*fa-/', '', $icon))
                            <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ $brand }}"><i class="fa-brands fa-{{ $brand }}"></i></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h3 class="sf-footer__title">{{ trans('website.categories') }}</h3>
                <ul class="sf-footer__links">
                    @foreach ($categoryTree->take(6) as $category)
                        <li><a href="{{ $category->url() }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="sf-footer__title">{{ trans('website.customer_service') }}</h3>
                <ul class="sf-footer__links">
                    <li><a href="{{ route('account.dashboard.index') }}">{{ trans('website.my_account') }}</a></li>
                    <li><a href="{{ route('account.orders.index') }}">{{ trans('website.my_orders') }}</a></li>
                    <li><a href="{{ route('account.wishlist.index') }}">{{ trans('website.wishlist') }}</a></li>
                    @foreach ($footerPages as $page)
                        <li><a href="{{ $page['url'] }}">{{ $page['name'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('contact.create') }}">{{ trans('website.contact') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="sf-footer__title">{{ trans('website.contact_info') }}</h3>
                <ul class="sf-footer__links sf-footer__contact">
                    @if (setting('store_phone'))
                        <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ setting('store_phone') }}" dir="ltr">{{ setting('store_phone') }}</a></li>
                    @endif
                    @if (setting('store_email'))
                        <li><i class="fa-regular fa-envelope"></i> <a href="mailto:{{ setting('store_email') }}">{{ setting('store_email') }}</a></li>
                    @endif
                    @if (setting('storefront_address'))
                        <li><i class="fa-solid fa-location-dot"></i> <span>{{ setting('storefront_address') }}</span></li>
                    @endif
                </ul>

                @if (setting('newsletter_enabled'))
                    <h3 class="sf-footer__title mt-4">{{ trans('website.newsletter') }}</h3>
                    <p class="small mb-0">{{ trans('website.newsletter_hint') }}</p>
                    <form class="sf-newsletter" action="{{ route('subscribers.store') }}" method="POST">
                        @csrf
                        <input type="email" name="email" required placeholder="{{ trans('website.email_placeholder') }}" aria-label="{{ trans('website.email_placeholder') }}">
                        <button type="submit" class="sf-btn sf-btn--primary">{{ trans('website.subscribe') }}</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="sf-footer__bottom">
            <span>© {{ date('Y') }} <a href="{{ route('home') }}">{{ $storeName }}</a>. {{ trans('website.rights') }}.</span>
            <span class="sf-footer__pay">
                <img src="/payments.webp" alt="mada, visa, mastercard, apple pay" loading="lazy" height="28">
            </span>
        </div>
    </div>
</footer>
