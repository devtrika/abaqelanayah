<?php

namespace Modules\Account\Http\Controllers;

use Modules\Support\Money;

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

        return view('public.account.orders.index', compact('orders'));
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

        return view('public.account.orders.show', compact('order'));
    }

    public function mybill($id) {
        $order = \Modules\Order\Entities\Order::
                with(['products', 'coupon', 'taxes'])
                ->where('print', $id)
                ->firstOrFail();
        $subtotalwithout = Money::inDefaultCurrency($order->sub_total->amount() * .85);
        $taxvalue = Money::inDefaultCurrency($order->sub_total->amount() * .15);
        dd($subtotalwithout,$taxvalue);
        return view('public.account.orders.mybill', compact('order', 'subtotalwithout', 'taxvalue'));
    }
}
