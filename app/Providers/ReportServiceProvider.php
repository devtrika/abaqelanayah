<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;

class ReportServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('admin.reports.*', function ($view) {
            $view->with('request', $this->app['request']);
        });

        $this->addAdminAssets('admin.reports.index', ['admin.report.css', 'admin.report.js']);
    }
}
