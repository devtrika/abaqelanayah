<?php

namespace Modules\Product\Admin;

use Modules\Admin\Ui\AdminTable;
use Modules\Product\Entities\Product;

class ProductTable extends AdminTable {

    /**
     * Raw columns that will not be escaped.
     *
     * @var array
     */
    protected $rawColumns = ['price'];

    /**
     * Make table response for the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function make() {

        return $this->newTable()
                        ->editColumn('thumbnail', function ($product) {
                            return view('admin::partials.table.image', [
                                'file' => $product->base_image,
                            ]);
                        })
                        ->editColumn('price', function (Product $product) {
                            return product_price_formatted($product, function ($price, $specialPrice) use ($product) {
                                if ($product->hasSpecialPrice() && ($product->price != $product->special_price)) {
                                    return "<span class='m-r-5'>{$specialPrice}</span>
                            <del class='text-red'>{$price}</del>";
                                }

                                return "<span class='m-r-5'>{$price}</span>";
                            });
                        })
//                                ->editColumn('is_bundle', function ($product) {
//                    return $product->is_bundle == '1' ? trans('attribute::admin.table.yes') : trans('attribute::admin.table.no');
//                })
//                        ->editColumn('inmain', function ($product) {
//                    return $product->is_bundle == '1' ? trans('attribute::admin.table.yes') : trans('attribute::admin.table.no');
//                })
                        ->editColumn('model', function ($product) {
                    return $product->model;
                })->editColumn('serialnumber', function ($product) {
                    return $product->serialnumber;
                });
    }

}
