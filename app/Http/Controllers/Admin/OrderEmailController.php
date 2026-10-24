<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Mail\Invoice;
use Illuminate\Support\Facades\Mail;

class OrderEmailController
{
    /**
     * Store a newly created resource in storage.
     *
     * @param \App\Models\Order $order
     * @return \Illuminate\Http\Response
     */
    public function store(Order $order)
    {
        Mail::to($order->customer_email)
            ->send(new Invoice($order));

        return back()->with('success', trans('order::messages.invoice_sent'));
    }
}
