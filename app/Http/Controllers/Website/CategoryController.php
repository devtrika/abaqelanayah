<?php

namespace App\Http\Controllers\Website;

use App\Models\Category;

class CategoryController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('website.categories.index', [
            'categories' => Category::all()->nest(),
        ]);
    }
}
