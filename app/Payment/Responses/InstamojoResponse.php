<?php

namespace App\Payment\Responses;

use App\Models\Order;
use App\Payment\ShouldRedirect;
use App\Payment\GatewayResponse;
use App\Payment\HasTransactionReference;

class InstamojoResponse extends GatewayResponse implements ShouldRedirect, HasTransactionReference
{
    private $order;
    private $clientResponse;

    public function __construct(Order $order, array $clientResponse)
    {
        $this->order = $order;
        $this->clientResponse = $clientResponse;
    }

    public function getOrderId()
    {
        return $this->order->id;
    }

    public function getRedirectUrl()
    {
        return $this->clientResponse['longurl'];
    }

    public function getTransactionReference()
    {
        return $this->clientResponse['payment_id'];
    }
}
