<?php

namespace App\Http\Controllers\Website;

use App\Facades\Cart;

class CartCrossSellProductsController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Cart::crossSellProducts();
    }
}
