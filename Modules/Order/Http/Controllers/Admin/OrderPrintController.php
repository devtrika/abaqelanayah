<?php

namespace Modules\Order\Http\Controllers\Admin;

use Modules\Order\Entities\Order;
use Modules\Support\Money;

class OrderPrintController {

    /**
     * Show the specified resource.
     *
     * @param \Modules\Order\Entities\Order $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order) {
        $order->load('products', 'coupon', 'taxes');
        dd($order);
        $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() * .85);
        $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() * .15);
        return view('order::admin.orders.print.show', compact('order', 'subtotalwithout', 'taxvalue'));
    }
}
