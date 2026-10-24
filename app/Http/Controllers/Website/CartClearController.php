<?php

namespace App\Http\Controllers\Website;

use App\Facades\Cart;

class CartClearController
{
    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        Cart::clear();

        return Cart::instance();
    }
}
