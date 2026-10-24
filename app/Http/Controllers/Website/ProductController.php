<?php

namespace App\Http\Controllers\Website;

use Illuminate\Routing\Controller;
use App\Models\Review;
use App\Models\Product;
use App\Events\ProductViewed;
use App\Filters\ProductFilter;
use App\Http\Middleware\SetProductSortOption;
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
     * @param \App\Models\Product $model
     * @param \App\Filters\ProductFilter $productFilter
     * @return \Illuminate\Http\Response
     */
    public function index(Product $model, ProductFilter $productFilter) {
        $products = $this->searchProducts($model, $productFilter);
        if (request()->expectsJson()) {
            return $products;
        }

        return view('website.products.index', [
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
        return view('website.products.show', compact('product', 'relatedProducts', 'upSellProducts', 'review', 'productColors'));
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
        return view('website.products.bundles');
    }

    public function bundless($id) {
        $partnershipcode = Cookie::get('partnershipcode');
        $brand = \App\Models\Brand::where('slug', $id)->first();
        if (!$partnershipcode) {
            Cookie::queue('brand_id', null, -1);
            $value = Cookie::get('brand_id');
            $minutes = 60 * 240;
            Cookie::queue('brand_id', $brand['id'], $minutes);
        }
        return view('website.products.bundles')->with(['brands_id' => $brand['id']]);
    }
}
