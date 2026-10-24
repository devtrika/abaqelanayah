<?php

namespace App\Http\Controllers\Website;

use App\Models\Tag;
use App\Models\Product;
use App\Filters\ProductFilter;
use App\Http\Controllers\Website\ProductSearch;

class TagProductController
{
    use ProductSearch;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($slug, Product $model, ProductFilter $productFilter)
    {
        request()->merge(['tag' => $slug]);

        if (request()->expectsJson()) {
            return $this->searchProducts($model, $productFilter);
        }

        return view('website.products.index', [
            'tagName' => Tag::findBySlug($slug)->name,
        ] + $this->productListing($model, $productFilter));
    }
}
