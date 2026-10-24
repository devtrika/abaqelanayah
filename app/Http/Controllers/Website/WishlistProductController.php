<?php

namespace App\Http\Controllers\Website;

class WishlistProductController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return auth()->user()
            ->wishlist()
            ->with('files')
            ->latest()
            ->paginate(20);
    }
}
