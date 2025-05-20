<!-- <ul class="list-inline sidebar-menu">
    @foreach ($menu->menus() as $menu)
        <li class="{{ $menu->hasSubMenus() ? 'dropdown multi-level' : '' }}">
            <a href="{{ $menu->url() }}" class="menu-item" target="{{ $menu->target() }}">
                @if ($type === 'category_menu' && $menu->hasIcon())
                    <span class="menu-item-icon">
                        <i class="{{ $menu->icon() }}"></i>
                    </span>
                @endif

                {{ $menu->name() }}
            </a>

            @if ($menu->hasSubMenus())
                @include('public.layout.sidebar_menu.dropdown', ['subMenus' => $menu->subMenus()])
            @endif
        </li>
    @endforeach

    @if ($type === 'category_menu')
        <li class="more-categories">
            <a href="{{ route('categories.index') }}" class="menu-item">
                <span class="menu-item-icon">
                    <i class="las la-plus-square"></i>
                </span>

                {{ trans('storefront::layout.all_categories') }}
            </a>
        </li>
    @endif
</ul> -->
<?php
    $lang = Config::get('app.locale');
    ?>
<ul class="list-inline sidebar-menu">
    {{-- @if (is_multilingual())
    <li class="px-3">
        <select class="form-control custom-select" onchange="location = this.value">
            @foreach (supported_locales() as $locale => $language)
            <option value="{{ localized_url($locale) }}" {{ locale() != $locale ? 'selected' : '' }}>
                    {{ $language['name'] }}
        </option>
        @endforeach
    </select>
    </li>
    @endif --}}

    @if (is_multilingual())
    <li class=" multi-level">

            @foreach (supported_locales() as $locale => $language)
        @if($locale != $lang)    <a  href="{{ localized_url($locale) }}">{{ $language['name'] }}</a>@endif
            @endforeach


<!--        <ul class="list-inline">
            @foreach (supported_locales() as $locale => $language)
            <li><a   href="{{ localized_url($locale) }}">{{ $language['name'] }}</a></li>
            @endforeach
        </ul>-->
    </li>
    @endif


                                    <li class="menu-item"><a href="{{ route('home') }}" class="menu-item @if(Request::is('/')||Request::is($lang)||Request::is('home'))active @endif"> {{$lang=='en'  ? 'Home':'الرئيسية'}}</a></li>

                                    <li class="dropdown multi-level">
                                        <a href="/products" class="menu-item">
                                            {{$lang=='en'  ? 'Products':'المنتجات'}}
                                        </a>

                                        <ul class="list-inline">
                                            <?php $categories = Modules\Category\Entities\Category::where('is_active', '1')->whereNull('parent_id')->get() ?>

                                            <li><a href="/products">{{ $lang=='en' ? 'All Products' : 'جميع المنتجات' }}</a></li>

                                            @foreach ($categories as $category)
                                            <li><a href="{{ route('categories.products.index', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li class="menu-item"><a href="/bundles" class="menu-item @if(Request::is($lang.'/bundles')||Request::is($lang.'/bundles/*'))active @endif">{{$lang=='en'  ? 'Bundles':'الباقات'}}</a></li>
                                    <li class="menu-item"><a href="/partners" class="menu-item  @if(Request::is($lang.'/partners')||Request::is($lang.'/partners/*'))active @endif ">{{$lang=='en'  ? 'Partners':'الشركاء'}}</a></li>

                                    <li class="menu-item"><a href="{{ route('compare.index') }}" class="menu-item @if(Request::is($lang.'/compare')||Request::is($lang.'/compare/*'))active @endif">{{ trans('storefront::layout.compare') }} (<span v-text="compareListCount"></span>)</a></li>

                                    <?php $pages = Modules\Page\Entities\Page::where('is_up', '1')->get(); ?>
                                    @foreach($pages as $page)
                                    <li class="menu-item"><a href="/{{$page['slug']}}" class="menu-item">{{$page->translate($lang)['name']}}</a></li>
                                    @endforeach
                                    <li class="menu-item"><a href="{{ route('contact.create') }}" class="menu-item  @if(Request::is($lang.'/contact')||Request::is($lang.'/contact/*'))active @endif">{{ trans('storefront::contact.contact') }} </a></li>

                                @auth
                                {{-- <li class="menu-item">
                            <a href="{{ route('account.dashboard.index') }}" class="menu-item d-flex align-items-center border-left">
<span class="las la-user h4 m-0 mr-1"></span>
                                                <span>
                                                    {{ trans('storefront::layout.account') }}
                                                </span>
                                            </a>
                                        </li> --}}

                                        <li class="dropdown multi-level">
                                            <a href="#" class="menu-item">
                                                <span class="menu-item-icon">
                                                    <i class="las la-user h4 m-0"></i>
                                                </span>
                                                {{ trans('storefront::layout.account') }}
                                            </a>

                                            <ul class="list-inline">
                                                <li><a href="{{ route('account.dashboard.index') }}">{{ trans('storefront::account.pages.my_profile') }}</a></li>
                                                <li><a href="{{ route('account.orders.index') }}">{{ trans('storefront::account.pages.my_orders') }}</a></li>
                                                <li><a href="{{ route('account.wishlist.index') }}">{{ trans('storefront::account.pages.my_wishlist') }} (<span v-text="wishlistCount"></span>)</a></li>
                                                <li><a href="{{ route('logout') }}">{{ trans('storefront::account.pages.logout') }}</a></li>
                                            </ul>
                                        </li>

                                        @else
                                        <li class="menu-item">
                                            <a href="{{ route('login') }}" class="menu-item d-flex align-items-center">
                                                <span class="las la-user h4 m-0 mr-1"></span>
                                                <span>{{ trans('storefront::layout.login') }}</span>
                                            </a>
                                        </li>
                                        @endauth
</ul>
