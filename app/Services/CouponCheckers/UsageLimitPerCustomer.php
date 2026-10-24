<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\CouponUsageLimitReachedException;

class UsageLimitPerCustomer
{
    public function handle($coupon, Closure $next)
    {
        if ($coupon->perCustomerUsageLimitReached()) {
            throw new CouponUsageLimitReachedException;
        }

        return $next($coupon);
    }
}
