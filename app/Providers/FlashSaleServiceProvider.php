<?php

namespace App\Providers;

use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use App\Admin\FlashSaleTabs;

class FlashSaleServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('flash_sales', FlashSaleTabs::class);

        $this->addAdminAssets('admin.flash_sales.(create|edit)', ['admin.media.js', 'admin.flashsale.js']);
    }
}
