<?php

namespace App\Providers;

use App\Models\Menu;
use App\Listeners\CreateRootMenuItem;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class MenuEventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Menu::created(CreateRootMenuItem::class);
    }
}
