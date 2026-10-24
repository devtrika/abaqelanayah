<?php

namespace App\Providers;

use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;

class OrderServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->addAdminAssets('admin.orders.show', ['admin.order.css', 'admin.order.js']);
    }
}
