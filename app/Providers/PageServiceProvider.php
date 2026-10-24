<?php

namespace App\Providers;

use App\Admin\PageTabs;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use App\Http\Controllers\Website\PageController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class PageServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('pages', PageTabs::class);

        $this->registerPageRoute();
    }

    private function registerPageRoute()
    {
        $this->app->booted(function () {
            Route::get('{slug}', [PageController::class, 'show'])
                ->prefix(LaravelLocalization::setLocale())
                ->middleware(['localize', 'locale_session_redirect', 'localization_redirect', 'web'])
                ->name('pages.show');
        });
    }
}
