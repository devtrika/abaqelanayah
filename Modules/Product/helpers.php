<?php

use Modules\FlashSale\Entities\FlashSale;
use Illuminate\Support\Facades\Cookie;

if (!function_exists('product_price_formatted')) {

    /**
     * Get the selling price of the given product.
     *
     * @param \Modules\Product\Entities\Product $product
     * @param \Closure $callback
     * @return string
     */
    function product_price_formatted($product, $callback = null) {
        
//        if (FlashSale::contains($product)) {
//            $previousPrice = $product->getSellingPrice()->convertToCurrentCurrency()->format();
//            $flashSalePrice = FlashSale::pivot($product)->price->convertToCurrentCurrency()->format();
//
//            if (is_callable($callback)) {
//                return $callback($flashSalePrice, $previousPrice);
//            }
//
//            return "{$flashSalePrice} <span class='previous-price'>{$previousPrice}</span>";
//        }

        $price = $product->price->convertToCurrentCurrency()->format();
        $specialPrice = $price;
        $valid = false;
        $admin = false;
        $lang = \Lang::getLocale();
        if (\Request::is($lang . '/admin/*'))
            $admin = true;
        if (auth()->check()) {
            $valid = \Modules\Brand\Entities\BrandUser::where('user_id', \auth()->user()['id'])->whereNull('deleted_at')->first();
        }
$partnershipcode = Cookie::get('partnershipcode');

        if (($valid && $valid['status'] == '1')||$partnershipcode|| $admin ||setting('enabled_special_price'))
            $specialPrice = $product->getSpecialPrice()->convertToCurrentCurrency()->format();
        
        if (is_callable($callback)) {
            return $callback($price, $specialPrice);
        }

        if (!$product->hasSpecialPrice()) {
            return $price;
        }
        if ($specialPrice == $price)
            return $price;

        return "{$specialPrice}<span class='prev-price'><span class='space mx-1'>|</span><del>{$price}</del></span>";
    }

}
    