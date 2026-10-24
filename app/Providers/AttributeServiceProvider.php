<?php

namespace App\Providers;

use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use App\Admin\AttributeTabs;
use App\Admin\AttributeSetTabs;
use App\Admin\AttributeProductTabsExtender;

class AttributeServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('attributes', AttributeTabs::class);
        TabManager::register('attribute_sets', AttributeSetTabs::class);
        TabManager::extend('products', AttributeProductTabsExtender::class);

        $this->addAdminAssets('admin.(attributes|products).(create|edit)', ['admin.attribute.css', 'admin.attribute.js']);
    }
}
