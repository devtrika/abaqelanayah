<?php

namespace App\Http\Controllers\Website;

use App\Cart\Compare;

class CompareRelatedProductController
{
    /**
     * Display a listing of the resource.
     *
     * @param \App\Cart\Compare $compare
     * @return \Illuminate\Http\Response
     */
    public function index(Compare $compare)
    {
        return $compare->relatedProducts();
    }
}
