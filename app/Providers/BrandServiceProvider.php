<?php

namespace App\Providers;

use App\Admin\BrandTabs;
use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;

class BrandServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('brands', BrandTabs::class);

        $this->addAdminAssets('admin.brands.(create|edit)', [
            'admin.media.css', 'admin.media.js', 'admin.brand.js',
        ]);
    }
}
