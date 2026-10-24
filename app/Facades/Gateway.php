<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method \Illuminate\Support\Collection all()
 * @method array names()
 * @method \App\Payment\GatewayInterface get(string $name)
 * @method \App\Payment\GatewayManager register(string $name, callable|object $driver)
 * @method int count()
 * @method bool isEmpty()
 * @method bool isNotEmpty()
 *
 * @see \App\Payment\GatewayManager
 */
class Gateway extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\Payment\GatewayManager::class;
    }
}
