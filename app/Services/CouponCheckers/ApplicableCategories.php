<?php

namespace App\Services\CouponCheckers;

use Closure;
use App\Facades\Cart;
use App\Exceptions\InapplicableCouponException;

class ApplicableCategories
{
    public function handle($coupon, Closure $next)
    {
        $coupon->load('categories');

        if ($coupon->categories->isEmpty()) {
            return $next($coupon);
        }

        $cartItems = Cart::items()->filter(function ($cartItem) use ($coupon) {
            return $coupon->categories->intersect($cartItem->product->categories)->isNotEmpty();
        });

        if ($cartItems->isEmpty()) {
            throw new InapplicableCouponException;
        }

        return $next($coupon);
    }
}
