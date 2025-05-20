<?php

namespace Modules\Brand\Http\Controllers;

use Illuminate\Support\Facades\Cookie;
use Modules\Brand\Entities\Brand;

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
        return view('public.brands.index', [
            'brands' => Brand::with('files')->get(),
        ]);
    }

    public function partners()
    {
        //dd(Brand::with('files')->get());
        return view('public.partners.index', [
            'brands' => Brand::with('files')->get(),
        ]);
    }

    public function partnerShow($id)
    {
//        $minutes = 60 * 24;
//        Cookie::queue('brand_id', $id, $minutes);
        return redirect('/');
    }
}
