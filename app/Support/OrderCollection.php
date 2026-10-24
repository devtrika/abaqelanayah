<?php

namespace App\Support;

use App\Support\Money;
use App\Models\Order;
use Illuminate\Support\Collection;

class OrderCollection extends Collection
{
    public function sumTotal()
    {
        $total = $this->sum(function (Order $order) {
            return $order->total->amount();
        });

        return Money::inDefaultCurrency($total);
    }
}
