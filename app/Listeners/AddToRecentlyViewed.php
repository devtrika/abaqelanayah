<?php

namespace App\Listeners;

use Exception;
use App\Support\RecentlyViewed;
use App\Events\ProductViewed;

class AddToRecentlyViewed
{
    /**
     * The recently viewed instance.
     *
     * @var \App\Support\RecentlyViewed
     */
    private $recentlyViewed;

    /**
     * Create a new event listener.
     *
     * @param \App\Support\RecentlyViewed $recentlyViewed
     */
    public function __construct(RecentlyViewed $recentlyViewed)
    {
        $this->recentlyViewed = $recentlyViewed;
    }

    /**
     * Handle the event.
     *
     * @param \App\Events\ProductViewed $event
     * @return void
     */
    public function handle(ProductViewed $event)
    {
        try {
            $this->recentlyViewed->store($event->product);
        } catch (Exception $e) {
            //
        }
    }
}
