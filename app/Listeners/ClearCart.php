<?php

namespace App\Listeners;

use App\Facades\Cart;

class ClearCart
{
    /**
     * Handle the event.
     *
     * @return void
     */
    public function handle()
    {
        Cart::clear();
    }
}
