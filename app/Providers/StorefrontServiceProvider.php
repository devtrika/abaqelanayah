<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use App\Models\FlashSale;
use App\Admin\StorefrontTabs;
use App\Http\ViewComposers\LayoutComposer;
use App\Http\ViewComposers\HomePageComposer;
use App\Http\ViewComposers\StorefrontTabsComposer;
use App\Http\ViewComposers\ProductShowPageComposer;
use App\Http\ViewComposers\ProductIndexPageComposer;

class StorefrontServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! is_null(setting('storefront_active_flash_sale_campaign'))) {
            FlashSale::activeCampaign(setting('storefront_active_flash_sale_campaign'));
        }

        TabManager::register('storefront', StorefrontTabs::class);

        View::composer('website.layout', LayoutComposer::class);
        View::composer('website.home.index', HomePageComposer::class);
        View::composer('website.products.index', ProductIndexPageComposer::class);
        View::composer('website.products.bundles', ProductIndexPageComposer::class);
        View::composer('website.products.show', ProductShowPageComposer::class);
        View::composer('admin.storefront.tabs.*', StorefrontTabsComposer::class);

        Paginator::defaultView('website.pagination');

        $this->addAdminAssets('admin.storefront.settings.edit', [
            'admin.storefront.css', 'admin.media.css', 'admin.storefront.js', 'admin.media.js',
        ]);
    }
}
