<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class ProductEventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        \App\Events\ProductViewed::class => [
            \App\Listeners\IncrementProductView::class,
            \App\Listeners\AddToRecentlyViewed::class,
        ],
        \App\Events\ShowingProductList::class => [
            \App\Listeners\StoreSearchTerm::class,
        ],
    ];
}
