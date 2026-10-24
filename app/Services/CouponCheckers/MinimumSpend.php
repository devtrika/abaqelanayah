<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\MinimumSpendException;

class MinimumSpend
{
    public function handle($coupon, Closure $next)
    {
        if ($coupon->didNotSpendTheRequiredAmount()) {
            throw new MinimumSpendException($coupon->minimum_spend);
        }

        return $next($coupon);
    }
}
