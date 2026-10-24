<?php

namespace App\Http\Controllers\Website;

use Illuminate\Support\Facades\Cookie;
use App\Models\Brand;

class BrandController
{
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('website.brands.index', [
            'brands' => Brand::with('files')->get(),
        ]);
    }

}
