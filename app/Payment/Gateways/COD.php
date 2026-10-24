<?php

namespace App\Payment\Gateways;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Payment\GatewayInterface;
use App\Payment\Responses\NullResponse;

class COD implements GatewayInterface
{
    public $label;
    public $description;

    public function __construct()
    {
        $this->label = setting('cod_label');
        $this->description = setting('cod_description');
    }

    public function purchase(Order $order, Request $request)
    {
        return new NullResponse($order);
    }

    public function complete(Order $order)
    {
        return new NullResponse($order);
    }
}
