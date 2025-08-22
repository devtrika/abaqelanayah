<?php

namespace Modules\Product\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Review\Entities\Review;
use Modules\Product\Entities\Product;
use Modules\Product\Events\ProductViewed;
use Modules\Product\Filters\ProductFilter;
use Modules\Product\Http\Middleware\SetProductSortOption;
use Illuminate\Support\Facades\Cookie;

class ProductController extends Controller {

    use ProductSearch;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware(SetProductSortOption::class)->only('index');
    }

    /**
     * Display a listing of the resource.
     *
     * @param \Modules\Product\Entities\Product $model
     * @param \Modules\Product\Filters\ProductFilter $productFilter
     * @return \Illuminate\Http\Response
     */
    public function index(Product $model, ProductFilter $productFilter) {
        $products = $this->searchProducts($model, $productFilter);
        if (request()->expectsJson()) {
            return $products;
        }

        return view('public.products.index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the specified resource.
     *
     * @param string $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug) {
        $product = Product::findBySlug($slug);
        $relatedProducts = $product->relatedProducts()->forCard()->get();
        $productColors = $product->productColor;
        $upSellProducts = $product->upSellProducts()->forCard()->get();
        $review = $this->getReviewData($product);

        event(new ProductViewed($product));

        //dd($productColor);
        return view('public.products.show', compact('product', 'relatedProducts', 'upSellProducts', 'review', 'productColors'));
    }

    private function getReviewData(Product $product) {
        if (!setting('reviews_enabled')) {
            return;
        }

        return Review::countAndAvgRating($product);
    }

    public function bundles(Product $model, ProductFilter $productFilter) {
        if (request()->expectsJson()) {
            return $this->searchBundles($model, $productFilter);
        }
        return view('public.products.bundles');
    }

    public function bundless($id) {
        $partnershipcode = Cookie::get('partnershipcode');
        $brand = \Modules\Brand\Entities\Brand::where('slug', $id)->first();
        if (!$partnershipcode) {
            Cookie::queue('brand_id', null, -1);
            $value = Cookie::get('brand_id');
            $minutes = 60 * 240;
            Cookie::queue('brand_id', $brand['id'], $minutes);
        }
        return view('public.products.bundles')->with(['brands_id' => $brand['id']]);
    }
}
