<?php

namespace App\Http\Controllers\Website;

class AccountReviewController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reviews = auth()->user()
            ->reviews()
            ->with('product.files')
            ->whereHas('product')
            ->paginate(20);

        return view('website.account.reviews.index', compact('reviews'));
    }
}
