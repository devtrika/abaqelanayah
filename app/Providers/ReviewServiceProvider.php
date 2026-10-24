<?php

namespace App\Providers;

use App\Admin\ReviewTabs;
use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use App\Admin\ReviewProductTabsExtender;

class ReviewServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('reviews', ReviewTabs::class);
        TabManager::extend('products', ReviewProductTabsExtender::class);
    }
}
