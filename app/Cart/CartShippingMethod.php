<?php

namespace App\Cart;

use App\Support\Money;

class CartShippingMethod implements \JsonSerializable
{
    private $cart;
    private $shippingMethodCondition;

    public function __construct($cart, $shippingMethodCondition)
    {
        $this->cart = $cart;
        $this->shippingMethodCondition = $shippingMethodCondition;
    }

    public function name()
    {
        return $this->shippingMethodCondition->getAttribute('shipping_method')->name;
    }

    public function label()
    {
        return $this->shippingMethodCondition->getAttribute('shipping_method')->label;
    }

    public function cost()
    {
        return Money::inDefaultCurrency($this->calculate());
    }

    private function calculate()
    {
        return $this->shippingMethodCondition->getCalculatedValue($this->cart->subTotal()->amount());
    }

    public function jsonSerialize(): mixed
    {
        return [
            'name' => $this->name(),
            'label' => $this->label(),
            'cost' => $this->cost(),
        ];
    }
}
