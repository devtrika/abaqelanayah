<?php

namespace App\Http\Controllers\Website;

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Filters\ProductFilter;
use App\Events\ShowingProductList;

trait ProductSearch {

    /**
     * Search products for the request.
     *
     * @param \App\Models\Product $model
     * @param \App\Filters\ProductFilter $productFilter
     * @return \Illuminate\Http\Response
     */
    public function searchProducts(Product $model, ProductFilter $productFilter) {
        return response()->json($this->productListing($model, $productFilter));
    }

    /**
     * Filtered, paginated products for the listing pages plus the filterable attributes.
     *
     * @return array
     */
    public function productListing(Product $model, ProductFilter $productFilter) {
        $productIds = [];

        if (request()->filled('query') && request('query')) {
            $model = $model->search(request('query'));
            $productIds = $model->keys();
        }

        $query = $model->filter($productFilter);

        if (request()->filled('category')) {
            $productIds = (clone $query)->select('products.id')->resetOrders()->pluck('id');
        }

        $perPage = min(max((int) request('perPage', 30), 12), 60);
        $products = $query->paginate($perPage)->withQueryString();

        event(new ShowingProductList($products));

        return [
            'products' => $products,
            'attributes' => $this->getAttributes($productIds),
        ];
    }

    public function searchBundles(Product $model, ProductFilter $productFilter) {
        $productIds = [];

        if (request()->filled('query')) {
            $model = $model->search(request('query'));
            $productIds = $model->keys();
        }

        $query = $model->filter($productFilter);

        if (request()->filled('category')) {
            $productIds = (clone $query)->select('products.id')->resetOrders()->pluck('id');
        }

        $query->where('is_bundle', 1);

        $products = $query->paginate(request('perPage', 30));

        event(new ShowingProductList($products));

        return response()->json([
                    'products' => $products,
                    'attributes' => $this->getAttributes($productIds),
        ]);
    }

    private function getAttributes($productIds) {
        if (!request()->filled('category') || $this->filteringViaRootCategory()) {
            return collect();
        }

        return Attribute::with('values')
                        ->where('is_filterable', true)
                        ->whereHas('categories', function ($query) use ($productIds) {
                            $query->whereIn('id', $this->getProductsCategoryIds($productIds));
                        })
                        ->get();
    }

    private function filteringViaRootCategory() {
        return Category::whereTranslation('name', request('category'))
                        ->firstOrNew([])
                        ->isRoot();
    }

    private function getProductsCategoryIds($productIds) {
        return DB::table('product_categories')
                        ->whereIn('product_id', $productIds)
                        ->distinct()
                        ->pluck('category_id');
    }
}
