<?php

namespace App\Providers;

use App\Admin\CouponTabs;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;

class CouponServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('coupons', CouponTabs::class);
    }
}
