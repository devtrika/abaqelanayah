<?php

namespace App\Listeners;

use App\Events\ProductViewed;

class IncrementProductView
{
    /**
     * Handle the event.
     *
     * @param \App\Events\ProductViewed $event
     * @return void
     */
    public function handle(ProductViewed $event)
    {
        $event->product->increment('viewed');
    }
}
