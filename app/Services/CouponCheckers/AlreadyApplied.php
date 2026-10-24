<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Facades\Cart;
use App\Exceptions\CouponAlreadyAppliedException;

class AlreadyApplied
{
    public function handle($coupon, Closure $next)
    {
        if (Cart::couponAlreadyApplied($coupon)) {
            throw new CouponAlreadyAppliedException;
        }

        return $next($coupon);
    }
}
