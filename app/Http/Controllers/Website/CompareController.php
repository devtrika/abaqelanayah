<?php

namespace App\Http\Controllers\Website;

use App\Cart\Compare;

class CompareController
{
    /**
     * Display a listing of the resource.
     *
     * @param \App\Cart\Compare $compare
     * @return \Illuminate\Http\Response
     */
    public function index(Compare $compare)
    {
        return view('website.compare.index', compact('compare'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \App\Cart\Compare $compare
     * @return \Illuminate\Http\Response
     */
    public function store(Compare $compare)
    {
        $compare->store(request('productId'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $productId
     * @param \App\Cart\Compare $compare
     * @return \Illuminate\Http\Response
     */
    public function destroy($productId, Compare $compare)
    {
        $compare->remove($productId);
    }
}
