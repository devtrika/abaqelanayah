<?php

namespace App\Payment;

use Illuminate\Http\Request;
use App\Models\Order;

interface GatewayInterface
{
    public function purchase(Order $order, Request $request);

    public function complete(Order $order);
}
