<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Facades\Cart;
use App\Exceptions\InapplicableCouponException;

class ExcludedCategories
{
    public function handle($coupon, Closure $next)
    {
        $coupon->load('excludeCategories');

        if ($coupon->excludeCategories->isEmpty()) {
            return $next($coupon);
        }

        foreach (Cart::items() as $cartItem) {
            if ($this->inExcludedCategories($coupon, $cartItem)) {
                throw new InapplicableCouponException;
            }
        }

        return $next($coupon);
    }

    private function inExcludedCategories($coupon, $cartItem)
    {
        return $coupon->excludeCategories->intersect($cartItem->product->categories)->isNotEmpty();
    }
}
