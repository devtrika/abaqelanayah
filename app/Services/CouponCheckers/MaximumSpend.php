<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Exceptions\MaximumSpendException;

class MaximumSpend
{
    public function handle($coupon, Closure $next)
    {
        if ($coupon->spentMoreThanMaximumAmount()) {
            throw new MaximumSpendException($coupon->maximum_spend);
        }

        return $next($coupon);
    }
}
