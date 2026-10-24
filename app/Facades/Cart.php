<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Cart\Cart store(int $productId, int $qty, array $options = [])
 * @method static \App\Cart\Cart instance()
 *
 * @see \App\Cart\Cart
 */
class Cart extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\Cart\Cart::class;
    }
}
