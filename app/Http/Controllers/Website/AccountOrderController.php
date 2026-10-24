<?php

namespace App\Http\Controllers\Website;

use App\Support\Money;

class AccountOrderController {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $orders = auth()->user()
                ->orders()
                ->latest()
                ->paginate(20);

        return view('website.account.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $order = auth()->user()
                ->orders()
                ->with(['products', 'coupon', 'taxes'])
                ->where('id', $id)
                ->firstOrFail();

        return view('website.account.orders.show', compact('order'));
    }

    public function mybill($id) {
        $order = \App\Models\Order::
                with(['products', 'coupon', 'taxes'])
                ->where('print', $id)
                ->firstOrFail();
        $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() / 1.15);
        $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() - ($order->sub_total->amount() / 1.15));
        return view('website.account.orders.mybill', compact('order', 'subtotalwithout', 'taxvalue'));
    }
}
