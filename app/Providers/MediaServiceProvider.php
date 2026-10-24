<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Http\ViewComposers\AssetsComposer;

class MediaServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('admin.file_manager.index', AssetsComposer::class);

        $this->addAdminAssets('admin.(media|file_manager).(index|edit)', ['admin.media.css', 'admin.media.js']);
    }
}
