<?php

namespace Modules\Page\Http\Controllers;

use Modules\Brand\Entities\Brand;
use Modules\Product\Entities\Product;
use Modules\Product\Events\ShowingProductList;
use Modules\Product\Filters\ProductFilter;
use Modules\Product\Http\Controllers\ProductSearch;
use Illuminate\Support\Facades\Cookie;
use function PHPSTORM_META\type;


class HomeController
{
    use ProductSearch;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Product $model, ProductFilter $productFilter)
    {
        $brand_id = Cookie::get('brand_id');
        $brand = [];
        if ($brand_id)
            $brand = Brand::with('files')->where(['slug' => $brand_id])->first();
        
        //dd($brand);
//        $this->data['bundles'] = $this->searchBundles($model, $productFilter);
//        dd($this->data);

        $bundles = Product::where('is_bundle', 1)->where('inmain', 1)->orderby('orderlist')->get();

        event(new ShowingProductList($bundles));
        $this->data['bundles'] = $bundles;
        $this->data['brand'] = $brand;
        return view('public.home.index', $this->data);
    }
}
