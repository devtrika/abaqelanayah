<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Support\Money;

class OrderPrintController {

    /**
     * Show the specified resource.
     *
     * @param \App\Models\Order $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order) {
        $order->load('products', 'coupon', 'taxes');
        $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() / 1.15);
        $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() - ($order->sub_total->amount() / 1.15));
        return view('admin.orders.print.show', compact('order', 'subtotalwithout', 'taxvalue'));
    }
}
