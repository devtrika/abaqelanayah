<?php

namespace App\Listeners;

class AddPlacedOrderToSession
{
    /**
     * Handle the event.
     *
     * @param \App\Events\OrderPlaced $event
     * @return void
     */
    public function handle($event)
    {
        session()->flash('placed_order', $event->order);
    }
}
