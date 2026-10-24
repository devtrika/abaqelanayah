<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;

class SalesAnalyticsController
{
    /**
     * Display a listing of the resource.
     *
     * @param \App\Models\Order $order
     * @return \Illuminate\Http\Response
     */
    public function index(Order $order)
    {
        return response()->json([
            'labels' => trans('admin::dashboard.sales_analytics.day_names'),
            'data' => $order->salesAnalytics(),
        ]);
    }
}
