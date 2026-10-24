<?php

namespace App\Payment\Responses;

use App\Models\Order;
use App\Payment\GatewayResponse;

class NullResponse extends GatewayResponse
{
    private $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function getOrderId()
    {
        return $this->order->id;
    }
}
