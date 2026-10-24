<?php

namespace App\Http\Controllers\Website;

use App\Models\Brand;
use App\Models\Product;
use App\Filters\ProductFilter;
use App\Http\Controllers\Website\ProductSearch;

class BrandProductController
{
    use ProductSearch;

    /**
     * Display a listing of the resource.
     *
     * @param string $slug
     * @param \App\Models\Product $model
     * @param \App\Filters\ProductFilter $productFilter
     * @return \Illuminate\Http\Response
     */
    public function index($slug, Product $model, ProductFilter $productFilter)
    {
        request()->merge(['brand' => $slug]);

        if (request()->expectsJson()) {
            return $this->searchProducts($model, $productFilter);
        }

        $brand = Brand::findBySlug($slug);

        return view('website.products.index', [
            'brandName' => $brand->name,
            'brandBanner' => $brand->banner->path,
        ] + $this->productListing($model, $productFilter));
    }
}
