<?php

namespace App\Providers;

use App\Models\Product;
use App\Listeners\SaveProductAttributes;
use App\Http\Requests\SaveProductAttributesRequest;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class AttributeEventServiceProvider extends ServiceProvider
{
    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Product::saving(function () {
            resolve(SaveProductAttributesRequest::class);
        });

        Product::saved(SaveProductAttributes::class);
    }
}
