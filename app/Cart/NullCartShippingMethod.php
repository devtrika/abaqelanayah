<?php

namespace App\Cart;

use App\Support\Money;

class NullCartShippingMethod implements \JsonSerializable
{
    public function name()
    {
        //
    }

    public function title()
    {
        //
    }

    public function cost()
    {
        return Money::inDefaultCurrency(0);
    }

    public function jsonSerialize(): mixed
    {
        return (object) [];
    }
}
