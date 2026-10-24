<?php

namespace App\Listeners;

use App\Models\Order;

class UpdateOrderStatus
{
    /**
     * Handle the event.
     *
     * @param \App\Events\OrderPlaced $event
     * @return void
     */
    public function handle($event)
    {
        $event->order->update(['status' => Order::PENDING]);
    }
}
