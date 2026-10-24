<?php

namespace App\Http\Controllers\Website;

class AccountWishlistController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('website.account.wishlist.index');
    }
}
