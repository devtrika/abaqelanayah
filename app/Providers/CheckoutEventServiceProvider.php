<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class CheckoutEventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        \App\Events\OrderPlaced::class => [
            \App\Listeners\UpdateOrderStatus::class,
            \App\Listeners\SendOrderEmails::class,
            \App\Listeners\AddPlacedOrderToSession::class,
        ],
    ];
}
