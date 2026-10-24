<?php

namespace App\Http\Controllers\Website;

use App\Models\FlashSale;

class FlashSaleProductController {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function nbk($order) {
        return view('website.layout.nbk', compact('order'));
    }

    public function index() {
        return FlashSale::active()->products->map->clean();
    }

    public function refundorderrequest($id) {
        $order = \App\Models\Order::where('id', $id)
                ->where('customer_id', auth()->id())
                ->first();
        if (!$order || $order->status == 'completed' || $order->status == 'refunded') {
            $msg = trans('admin::messages.refundrequestfail');
        } else {
            $order->status = 'refundrequest';
            $order->save();

            $status = new \App\Models\Status();
            $status->prod_id = $id;
            $status->user = auth()->id();
            $status->status = 'refundrequest';
            $status->save();
            $msg = trans('admin::messages.refundrequestsuc');
        }
        return back()->withSuccess($msg);
    }

}
