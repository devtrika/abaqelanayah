<?php

namespace Modules\Order\Admin;

use Modules\Admin\Ui\AdminTable;

class OrderTable extends AdminTable {

    /**
     * Make table response for the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function make() {
        return $this->newTable()
                        ->addColumn('customer_name', function ($order) {
                            return $order->customer_full_name;
                        })->addColumn('customer_phone', function ($order) {

                            return $order->customer_phone;
                        })->addColumn('customer_email', function ($order) {

                            return $order->customer_email;
                        })->addColumn('address', function ($order) {
                            $fulldata = \Modules\Order\Entities\Order::where('id', $order['id'])->first();
                            $address = $fulldata->shipping_floor;
                            return $address;
                        })->editColumn('total', function ($order) {
                            return $order->total->format();
                        })
                        ->editColumn('status', function ($order) {
                            return $order->status();
                        })->addColumn('customercode', function ($order) {
                    $fulldata = \Modules\Order\Entities\Order::where('id', $order['id'])->first();
                    if ($fulldata['customer_id']) {
                        $user = \Modules\User\Entities\User::where('id', $fulldata['customer_id'])->first();
                        if ($user) {
                            return $user['customercode'] ? $user['customercode'] : '';
                        }
                    }
                    return '';
                });
    }
}
