<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coupon;
use App\Traits\HasCrudActions;
use App\Http\Requests\SaveCouponRequest;

class CouponController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = Coupon::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'coupon::coupons.coupon';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.coupons';

    /**
     * Form requests for the resource.
     *
     * @var array|string
     */
    protected $validation = SaveCouponRequest::class;
}
