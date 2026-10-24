<?php

namespace App\Http\Controllers\Website;

use App\Facades\Cart;
use App\Models\Order;

class PaymentCanceledController
{
    /**
     * Store a newly created resource in storage.
     *
     * @param int $orderId
     * @param string $paymentMethod
     * @param \App\Services\OrderService $orderService
     * @return \Illuminate\Http\Response
     */
    public function store($orderId)
    {
        Order::where('id', $orderId)->delete();

        Cart::restoreStock();
    }
}
