<?php

namespace App\Shipping;

use App\Support\Manager;

class ShippingMethodManager extends Manager
{
    public function available()
    {
        return $this->all()->filter->available();
    }
}
