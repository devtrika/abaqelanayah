<header class="header-wrap">
    <?php
    $lang = Config::get('app.locale');
    ?>
    <div class="header-wrap-inner py-0">
        <div class="container">
            <div class="row flex-nowrap justify-content-between position-relative">
                <div class="header-column-left">
                    <div class="sidebar-menu-icon-wrap">
                        <div class="sidebar-menu-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                    <a href="{{ route('home') }}" class="header-logo">
                        @if (is_null($logo))
                        <!-- <h3>{{ setting('store_name') }}</h3> -->
                        <img src="/custom-theme/images/logo.svg" alt="logo">
                        @else
                        <img src="{{ $logo }}" alt="logo">
                        @endif
                    </a>
                </div>

                <div class="header-column-right d-flex px-0">
                    <nav class="navbar navbar-expand-sm pr-0 py-0 d-none d-lg-block">
                        <ul class="navbar-nav mega-menu horizontal-megamenu h-100 align-items-center">
                            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link p-2 menu-item @if(Request::is('/')||Request::is($lang)||Request::is('home'))active @endif"> {{$lang=='en'  ? 'Home':'الرئيسية'}}</a></li>

                                    {{-- <li class="nav-item"><a href="/products" class="nav-link p-2 menu-item @if(Request::is($lang.'/products')||Request::is($lang.'/products/*'))active @endif ">{{$lang=='en'  ? 'Products':'المنتجات'}}</a></li> --}}
                            <li class="nav-item dropdown">
                                <a href="/products" class="nav-link p-2 menu-item d-flex align-items-center dropdown-toggle" >
                            <span>{{$lang=='en'  ? 'Products':'المنتجات'}}</span>
                                        </a>

<!--                                        <div class="dropdown-menu">
                                            <?php $categories = Modules\Category\Entities\Category::where('is_active', '1')->get() ?>

                                            @foreach ($categories as $category)

                                            <a  class="dropdown-item"
                                                href="{{ route('categories.products.index', ['category' => $category->slug]) }}"

                                                >
                                                {{ $category->name }}
                                            </a>



                                            @endforeach

                                        </div>-->
                                    </li>
                                    <li class="nav-item"><a href="/bundles" class="nav-link p-2 menu-item @if(Request::is($lang.'/bundles')||Request::is($lang.'/bundles/*'))active @endif">{{$lang=='en'  ? 'Bundles':'الباقات'}}</a></li>
                                    <li class="nav-item"><a href="/partners" class="nav-link p-2 menu-item  @if(Request::is($lang.'/partners')||Request::is($lang.'/partners/*'))active @endif ">{{$lang=='en'  ? 'Partners':'الشركاء'}}</a></li>

                                    <li class="nav-item"><a href="{{ route('compare.index') }}" class="nav-link p-2 menu-item @if(Request::is($lang.'/compare')||Request::is($lang.'/compare/*'))active @endif">{{ trans('storefront::layout.compare') }} (<span v-text="compareListCount"></span>)</a></li>

                                    <?php $pages = Modules\Page\Entities\Page::where('is_up', '1')->get(); ?>
                                    @foreach($pages as $page)
                                    <li class="nav-item"><a href="/{{$page['slug']}}" class="nav-link p-2 menu-item">{{$page->translate($lang)['name']}}</a></li>
                                    @endforeach

                                    @if (is_multilingual())
                                    <li class="nav-item ">
                                    
                                            @foreach (supported_locales() as $locale => $language)
                                             @if($locale != $lang)    <a class="nav-link p-2 menu-item" href="{{ localized_url($locale) }}">{{ $language['name'] }}</a>@endif
                                        @endforeach
                                   
                                </li>
                                @endif


                                @auth
                                {{-- <li class="nav-item">
                            <a href="{{ route('account.dashboard.index') }}" class="nav-link p-2 menu-item d-flex align-items-center border-left">
<span class="las la-user h4 m-0 mr-1"></span>
                                                <span>
                                                    {{ trans('storefront::layout.account') }}
                                                </span> 
                                            </a>
                                        </li> --}}

                                        <li class="nav-item dropdown">
                                            <a href="{{ route('account.dashboard.index') }}" class="nav-link p-2 menu-item d-flex align-items-center border-left dropdown-toggle">
                                                <span class="las la-user h4 m-0 mr-1"></span>
                                                <span>{{ trans('storefront::layout.account') }}
                                                    {{-- <small><i class="las la-angle-down"></i></small> --}}
                                                </span>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('account.dashboard.index') }}">{{ trans('storefront::account.pages.my_profile') }}</a>
                                                <a class="dropdown-item" href="{{ route('account.orders.index') }}">{{ trans('storefront::account.pages.my_orders') }}</a>
                                                <a class="dropdown-item" href="{{ route('account.wishlist.index') }}">{{ trans('storefront::account.pages.my_wishlist') }} (<span v-text="wishlistCount"></span>)</a>
                                                <a class="dropdown-item" href="{{ route('logout') }}">{{ trans('storefront::account.pages.logout') }}</a>
                                            </div>
                                        </li>

                                        @else
                                        <li class="nav-item">
                                            <a href="{{ route('login') }}" class="nav-link p-2 menu-item d-flex align-items-center border-left">
                                                <span class="las la-user h4 m-0 mr-1"></span>
                                                <span>{{ trans('storefront::layout.login') }}</span> 
                                            </a>
                                        </li>
                                        @endauth
                                        <!--                        
                                                                    <li class="nav-item dropdown">
                                                                        <a href="#" class="nav-link p-2 menu-item d-flex align-items-center border-left dropdown-toggle" data-toggle="dropdown">
                                                                            <span class="las la-user h4 m-0 mr-1"></span>
                                                                            <span>Ahmed <small><i class="las la-angle-down"></i></small></span>
                                                                        </a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="#">Action</a>
                                                                            <a class="dropdown-item" href="#">Another action</a>
                                                                            <a class="dropdown-item" href="#">Another action</a>
                                                                        </div>
                                                                    </li>-->
                                        </ul>
                                        </nav>

                                        <!-- <a href="{{ route('account.wishlist.index') }}" class="header-wishlist">
                                            <div class="icon-wrap">
                                                <i class="lar la-heart"></i>
                                                <div class="count" v-text="wishlistCount"></div>
                                            </div>
                        
                                            <span>{{ trans('storefront::layout.favorites') }}</span>
                                        </a> -->

                                        <div class="header-icon">
                                            <header-search
                                                :categories="{{ $categories }}"
                                                :most-searched-keywords="{{ $mostSearchedKeywords }}"
                                                initial-query="{{ request('query') }}"
                                                initial-category="{{ request('category') }}"
                                                >
                                            </header-search>
                                        </div>

                                        <div class="header-cart header-icon m-0 px-2">
                                            <div class="icon-wrap">
                                                <i class="las la-shopping-cart"></i>
                                                <div class="count" v-text="cart.quantity"></div>
                                            </div>
                                            <!--<span>{{ trans('storefront::layout.shopping_cart') }}</span>-->
                                            <!-- <span v-html="cart.subTotal.inCurrentCurrency.formatted"></span> -->
                                        </div>
                                        </div>
                                        </div>
                                        </div>
                                        </div>
                                        </header>

