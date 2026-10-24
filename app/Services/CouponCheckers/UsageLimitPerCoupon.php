<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\CouponUsageLimitReachedException;

class UsageLimitPerCoupon
{
    public function handle($coupon, Closure $next)
    {
        if ($coupon->usageLimitReached()) {
            throw new CouponUsageLimitReachedException;
        }

        return $next($coupon);
    }
}
