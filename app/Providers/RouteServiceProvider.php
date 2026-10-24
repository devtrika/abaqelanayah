<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * URL prefix of the admin panel.
     */
    const ADMIN_PREFIX = 'trika';

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        Route::middleware('web')
            ->namespace('App\Http\Controllers\Website')
            ->group(base_path('routes/web.php'));

        if (! config('app.installed')) {
            return;
        }

        Route::group([
            'prefix' => LaravelLocalization::setLocale(),
            'middleware' => ['localize', 'locale_session_redirect', 'localization_redirect', 'web'],
        ], function () {
            Route::group([
                'namespace' => 'App\Http\Controllers\Admin',
                'prefix' => self::ADMIN_PREFIX,
                'middleware' => ['admin'],
            ], base_path('routes/admin.php'));

            Route::namespace('App\Http\Controllers\Website')
                ->group(base_path('routes/website.php'));
        });
    }
}
