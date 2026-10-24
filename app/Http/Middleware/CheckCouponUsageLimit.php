<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Facades\Cart;
use App\Exceptions\CouponUsageLimitReachedException;

class CheckCouponUsageLimit
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Cart::coupon()->usageLimitReached($request->customer_email)) {
            throw new CouponUsageLimitReachedException;
        }

        return $next($request);
    }
}
