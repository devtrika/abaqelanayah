<?php

namespace Modules\Order\Http\Controllers\Admin;

use Modules\Order\Entities\Order;
use Illuminate\Support\Facades\Mail;
use Modules\Order\Mail\OrderStatusChanged;

class OrderStatusController {

    /**
     * Update the specified resource in storage.
     *
     * @param \Modules\Order\Entities\Order $request
     * @return \Illuminate\Http\Response
     */
    public function update(Order $order) {
        $order->update(['status' => request('status')]);
        $status = new \Modules\Brand\Entities\Status();
        $status->prod_id = $order->id;
        $status->user = \Auth::user()->id;
        $status->status = request('status');
        $status->save();
        $message = trans('order::messages.status_updated');

        if (setting('order_status_email')) {
            Mail::to($order->customer_email)
                    ->send(new OrderStatusChanged($order));
        }

        return $message;
    }

}
