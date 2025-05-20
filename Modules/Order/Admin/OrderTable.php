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
                        }) ->addColumn('customer_phone', function ($order) {
                           
                            return $order->customer_phone;
                        })->addColumn('address', function ($order) {
                            $fulldata = \Modules\Order\Entities\Order::where('id', $order['id'])->first();
                            $address = \Modules\Page\Entities\City::where('id', $fulldata->shipping_city)->first()['name'] . '_' .
                                    \Modules\Page\Entities\Region::where('id', $fulldata->shipping_region)->first()['name'] . '_' .
                                    $fulldata->shipping_block . '_' .
                                    $fulldata->shipping_street . '_' .
                                    $fulldata->shipping_avenue . '_' .
                                    $fulldata->shipping_building . '_' .
                                    $fulldata->shipping_floor . '_' .
                                    $fulldata->shipping_flat;
                            return $address;
                        })->addColumn('partner', function ($order) {
                            $fulldata = \Modules\Order\Entities\Order::where('id', $order['id'])->first();
                            $code = \Modules\Brand\Entities\BrandUser::where('user_id', $fulldata['customer_id'])->first();
                            if ($code) {
                                $partner = \Modules\Brand\Entities\Brand::where('id', $code['brand_id'])->first();
                                return $partner['name'];
                            }
                            return '';
                        })->addColumn('membershipcode', function ($order) {
                            $fulldata = \Modules\Order\Entities\Order::where('id', $order['id'])->first();
                            $code = \Modules\Brand\Entities\BrandUser::where('user_id', $fulldata['customer_id'])->first();
                            if ($code) {
                                return $code['nums'];
                            }
                            return '';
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
