<?php

namespace App\Http\Controllers\Website;

use App\Models\Product;
use App\Models\Category;
use App\Filters\ProductFilter;
use App\Http\Controllers\Website\ProductSearch;

class CategoryProductController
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
        request()->merge(['category' => $slug]);

        if (request()->expectsJson()) {
            return $this->searchProducts($model, $productFilter);
        }

        $category = Category::findBySlug($slug);

        return view('website.products.index', [
            'categoryName' => $category->name,
            'categoryBanner' => $category->banner->path,
        ] + $this->productListing($model, $productFilter));
    }
}
