<?php

namespace App\Http\Controllers\Admin;

use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Bulk create / update products from an Excel sheet (admin products page).
 */
class ProductImportController
{
    public function store(Request $request) {
        
//        $category = \App\Models\Category::find(127);
//$category->products()->withTrashed()->restore();
//        dd(1);
        if (isset($request['importproducts']) && $request['importproducts']) {
            $import = new \App\Imports\BrandUserImport();
            ini_set('max_execution_time', 3000);
            Excel::import($import, $request['importproducts']);

            foreach ($import->rows->skip(1) as $rs) {
                $in_stock = '0';
                $qty = 0;
                if ($rs[5] !== '') {
                    $qty = max(0, (int) $rs[5]);
                    $in_stock = $qty > 0 ? '1' : '0';
                }

                $product = \App\Models\Product::withTrashed()->where('serialnumber', $rs[0])->first();
                if (!$product) {
//for new products
                    $product = new \App\Models\Product();
                    if ($rs[3] != '') {
                        $product->price = $rs[3];
                    }
                    if ($rs[4] != '') {
                        $product->special_price = $rs[4];
                        $product->selling_price = $rs[4];
                    } else {
                        if ($rs[3] != '') {
                            $product->special_price = $rs[3];
                            $product->selling_price = $rs[3];
                        }
                    }
                    $product->qty = $qty;
                    $product->in_stock = $in_stock;

                    $product->manage_stock = '1';
                    if ($rs[0] != '')
                        $product->serialnumber = $rs[0];
                    if ($rs[1] != '')
                        $product->sku = $rs[1];
                    $product->is_active = '1';
                    $product->slug = 'product-' . $this->returnslug();

                    $product->save();
//for new products Translations
                    if ($rs[2] != '') {
                        $producttrans = new \App\Models\ProductTranslation();
                        $producttrans->product_id = $product->id;
                        $producttrans->name = $rs[2];
                        $producttrans->description = $rs[2];
                        $producttrans->locale = 'ar';
                        $producttrans->save();
                    }
                } else {
                    $product->deleted_at = null;
                    if ($rs[3] != '') {
                        $product->price = $rs[3];
                    }
                    if ($rs[4] != '') {
                        $product->special_price = $rs[4];
                        $product->selling_price = $rs[4];
                    } else {
                        if ($rs[3] != '') {
                            $product->special_price = $rs[3];
                            $product->selling_price = $rs[3];
                        } else {
                            $product->special_price = $product->price;
                            $product->selling_price = $product->price;
                        }
                    }
                    $product->qty = $qty;
                    $product->in_stock = $in_stock;
                    $product->manage_stock = '1';
                    if ($rs[0] != '')
                        $product->serialnumber = $rs[0];
                    if ($rs[1] != '')
                        $product->sku = $rs[1];
                    $product->is_active = '1';
                   // $product->slug = 'product-' . $this->returnslug();
                    try {
                        $product->save();
                    } catch (\Throwable $e) {
//                        dd($product, $rs,$e->getMessage());
                    }
                    if ($rs[2] != '') {
                        $producttrans = \App\Models\ProductTranslation::where('locale', 'ar')->where('product_id', $product->id)->first();
                        $producttrans->name = $rs[2];
                        $producttrans->description = $rs[2];
                        $producttrans->locale = 'ar';
                        $producttrans->save();
                    }
                }
                if ($rs[8] != '') {
                    $exist_brand = \App\Models\BrandTranslation::where('locale', 'ar')->where('name', $rs[8])->first();
                    if (!$exist_brand) {

                        $main = new \App\Models\Brand();
                        $main->is_active = 1;
                        $main->slug = 'brand-' . $this->returnslug();
                        $main->save();

                        $product->brand_id = $main->id;
                        $product->save();

                        $main = new \App\Models\BrandTranslation();
                        $main->category_id = $main->id;
                        $main->locale = 'ar';
                        $main->name = $rs[8];
                        $main->save();
                    } else {
                        $product->brand_id = $exist_brand->brand_id;
                        $product->save();
                    }
                }
                if ($rs[6] == 'All' || $rs[6] == 'all') {
                    $allctaegories = \App\Models\CategoryTranslation::where('locale', 'ar')->get();
                    foreach ($allctaegories as $category) {
                        $this->savecategoryforproduct($product->id, $category->id);
                    }
                } else {
                    if ($rs[6] != '') {
// check if Main category exist
                        $exist_main_category = \App\Models\CategoryTranslation::where('locale', 'ar')->where('name', $rs[6])->first();
// Add new Main Category if not exist
                        if (!$exist_main_category) {
                            $main = new \App\Models\Category();
//                    $main->parent_id = 0;
                            $main->is_searchable = 1;
                            $main->is_active = 1;
                            $maxPosition = \App\Models\Category::max('position');
                            $newPosition = $maxPosition ? $maxPosition + 1 : 0;
                            $main->position = $newPosition;
                            $main->slug = 'categories-' . $this->returnslug();
                            $main->save();

                            $exist_main_category = $main->id;

//save in translations 
                            $main = new \App\Models\CategoryTranslation();
                            $main->category_id = $exist_main_category;
                            $main->locale = 'ar';
                            $main->name = $rs[6];
                            $main->save();
                        } else {
                            $exist_main_category = $exist_main_category->category_id;
                        }
                        if ($exist_main_category && $rs[6] != '') {
                            $this->saveproductinmorethancategory($product->id, $exist_main_category);
                        }
                    }
                }
                if ($rs[7] != '' && $rs[7] != 'FALSE' && $rs[7] != 'false') {
// check if Sub category exist
                    $exist_sub_category = \App\Models\CategoryTranslation::where('locale', 'ar')->where('name', $rs[7])->first();
// Add new Sub Category if not exist
                    if (!$exist_sub_category && $rs[7] != '') {
                        $sub = new \App\Models\Category();
                        $sub->parent_id = $exist_main_category;
                        $sub->is_searchable = 1;
                        $sub->is_active = 1;
                        $maxPosition = \App\Models\Category::max('position');
                        $newPosition = $maxPosition ? $maxPosition + 1 : 0;
                        $sub->position = $newPosition;
                        $sub->slug = 'categories-' . $this->returnslug();
                        $sub->save();
                        $exist_sub_category = $sub->id;

//save in translations 
                        $sub = new \App\Models\CategoryTranslation();
                        $sub->category_id = $exist_sub_category;
                        $sub->locale = 'ar';
                        $sub->name = $rs[7];
                        $sub->save();
                    } else {
                        $exist_sub_category = $exist_sub_category->category_id;
                    }
                    if ($exist_sub_category && $rs[7] != '') {
                        $this->saveproductinmorethancategory($product->id, $exist_sub_category);
                    }
                }
            }
        }
        session()->put('success', trans('admin::messages.resource_saved'));
        return back()->withSuccess(trans('admin::messages.resource_saved'));
    }

    private function returnslug() {
        $number = '';
        for ($i = 0; $i < 20; $i++) {
            $number .= mt_rand(0, 9);
        }
        return $number;
    }

    private function saveproductinmorethancategory($product, $category) {
        $this->savecategoryforproduct($product, $category);
        $parent = \App\Models\Category::where('id', $category)->first();
        if ($parent) {
            if ($parent->parent_id) {
                $this->savecategoryforproduct($product, $parent->parent_id);
                $moreparent = \App\Models\Category::where('id', $parent->parent_id)->first();
                if ($moreparent && $moreparent->parent_id) {
                    $this->savecategoryforproduct($product, $moreparent->parent_id);
                    $moremoreparent = \App\Models\Category::where('id', $moreparent->parent_id)->first();
                    if ($moremoreparent && $moremoreparent->parent_id) {
                        $this->savecategoryforproduct($product, $moremoreparent->parent_id);
                    }
                }
            }
        }
        return 1;
    }

    private function savecategoryforproduct($product, $category) {
        $exists = DB::table('product_categories')
                ->where('product_id', $product)
                ->where('category_id', $category)
                ->exists();

        if (!$exists) {
            DB::table('product_categories')->insert([
                'product_id' => $product,
                'category_id' => $category
            ]);
        }return 1;
    }
}
