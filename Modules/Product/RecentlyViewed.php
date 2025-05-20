<?php

namespace Modules\Product;

use Darryldecode\Cart\Cart as DarryldecodeCart;
use Illuminate\Support\Facades\Cookie;

class RecentlyViewed extends DarryldecodeCart {

    public function store($product) {
        $product->load('reviews');

        $this->remove($product->id);
        $price = $product->selling_price->amount();
        $valid = false;
        if (auth()->check()) {
            $valid = \Modules\Brand\Entities\BrandUser::where('user_id', \auth()->user()['id'])->whereNull('deleted_at')->first();
        }
        $partnershipcode = Cookie::get('partnershipcode');
        if ((($valid && $valid['status'] == '1') || $partnershipcode))
            $price = $product->special_price->amount();

        if (setting('enabled_special_price'))
            $price = $product->special_price->amount();

        $brand_id = Cookie::get('brand_id');
        if ($brand_id && (($valid && $valid['status'] == '1') || $partnershipcode)) {
            $value = \Modules\Brand\Entities\BrandPrice::where('brand_id', $brand_id)->where('prod_id', $product->id)->whereNull('deleted_at')->first();

            if ($value && $value['price']) {
                $product->brand_price = $value->price;
                $product->save();
                $price = $value->price;
            } else {
                $product->brand_price = $product->special_price->amount();
                $product->save();
                $price = $product->special_price->amount();
            }
        }
        return $this->add([
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'quantity' => 1,
                    'attributes' => compact('product'),
        ]);
    }

    public function products() {
        return $this->getContent()->map(function ($item) {
                    return $item->attributes->product;
                });
    }

}
