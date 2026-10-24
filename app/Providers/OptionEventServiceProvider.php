<?php

namespace App\Providers;

use App\Models\Product;
use App\Listeners\SaveProductOptions;
use App\Http\Requests\SaveProductOptionsRequest;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class OptionEventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Product::saving(function () {
            resolve(SaveProductOptionsRequest::class);
        });

        Product::saved(SaveProductOptions::class);
    }
}
