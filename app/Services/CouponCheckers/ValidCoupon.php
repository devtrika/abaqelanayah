<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\InvalidCouponException;

class ValidCoupon
{
    public function handle($coupon, Closure $next)
    {
        if ($coupon->invalid()) {
            throw new InvalidCouponException;
        }

        return $next($coupon);
    }
}
