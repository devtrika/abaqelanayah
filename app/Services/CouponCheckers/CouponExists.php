<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\CouponNotExistsException;

class CouponExists
{
    public function handle($coupon, Closure $next)
    {
        if (is_null($coupon)) {
            throw new CouponNotExistsException;
        }

        return $next($coupon);
    }
}
