<?php

namespace App\Http\Controllers\Website;

class CartController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('website.cart.index');
    }
}
