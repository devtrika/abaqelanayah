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
\Modules\Product\Entities\Product::query()->update([
    'deleted_at' => now()
]);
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
                        })->editColumn('model', function ($product) {
                    return $product->model;
                })->editColumn('serialnumber', function ($product) {
                    return $product->serialnumber;
                })->editColumn('sku', function ($product) {
                    return $product->sku;
                });
    }
}
