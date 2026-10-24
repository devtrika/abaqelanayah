<?php

namespace App\Http\Controllers\Website;

use App\Facades\Cart;
use Illuminate\Pipeline\Pipeline;
use App\Models\Coupon;
use App\Services\CouponCheckers\ValidCoupon;
use App\Services\CouponCheckers\CouponExists;
use App\Services\CouponCheckers\MaximumSpend;
use App\Services\CouponCheckers\MinimumSpend;
use App\Services\CouponCheckers\AlreadyApplied;
use App\Services\CouponCheckers\ExcludedProducts;
use App\Services\CouponCheckers\ApplicableProducts;
use App\Services\CouponCheckers\ExcludedCategories;
use App\Services\CouponCheckers\UsageLimitPerCoupon;
use App\Services\CouponCheckers\ApplicableCategories;
use App\Services\CouponCheckers\UsageLimitPerCustomer;

class CartCouponController
{
    private $checkers = [
        CouponExists::class,
        AlreadyApplied::class,
        ValidCoupon::class,
        MinimumSpend::class,
        MaximumSpend::class,
        ApplicableProducts::class,
        ExcludedProducts::class,
        ApplicableCategories::class,
        ExcludedCategories::class,
        UsageLimitPerCoupon::class,
        UsageLimitPerCustomer::class,
    ];

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        $coupon = Coupon::findByCode(request('coupon'));

        resolve(Pipeline::class)
            ->send($coupon)
            ->through($this->checkers)
            ->then(function ($coupon) {
                Cart::applyCoupon($coupon);
            });

        return Cart::instance();
    }

    /**
     * Destroy resources by given ids.
     *
     * @return void
     */
    public function destroy()
    {
        Cart::removeCoupon();

        return Cart::instance();
    }
}
