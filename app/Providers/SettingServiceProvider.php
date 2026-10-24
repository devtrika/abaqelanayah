<?php

namespace App\Providers;

use App\Traits\AddsAsset;
use App\Admin\SettingTabs;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;

class SettingServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        TabManager::register('settings', SettingTabs::class);

        $this->addAdminAssets('admin.settings.edit', ['admin.setting.js']);
    }
}
