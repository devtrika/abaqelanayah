<?php

namespace Themes\Storefront\Http\Controllers;

use Modules\FlashSale\Entities\FlashSale;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\User\Http\Requests\UpdatePartner;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Config;
use Illuminate\Support\Facades\Cookie;
use Excel;
use Illuminate\Support\Facades\DB;

class FlashSaleProductController {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function nbk($order) {
        return view('public.layout.nbk', compact('order'));
    }

    public function index() {
        return FlashSale::active()->products->map->clean();
    }

    public function partnerregistration() {
        return view('public/auth/partner-registration/partner-registration');
    }

    public function importbulkproducts(\Illuminate\Http\Request $request) {
        
        $category = \Modules\Category\Entities\Category::find(139);
$category->products()->withTrashed()->restore();
dd($products);
        dd(1);
        if (isset($request['importproducts']) && $request['importproducts']) {
            $import = new \FleetCart\Imports\BrandUserImport();
            ini_set('max_execution_time', 3000);
            Excel::import($import, $request['importproducts']);

            foreach ($import->rows->skip(1) as $rs) {
                $in_stock = '0';
                $qty = 0;
                if ($rs[5] !== '') {
                    $qty = max(0, (int) $rs[5]);
                    $in_stock = $qty > 0 ? '1' : '0';
                }

                $product = \Modules\Product\Entities\Product::withTrashed()->where('serialnumber', $rs[0])->first();
                if (!$product) {
//for new products
                    $product = new \Modules\Product\Entities\Product();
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
                        $producttrans = new \Modules\Product\Entities\ProductTranslation();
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
                        $producttrans = \Modules\Product\Entities\ProductTranslation::where('locale', 'ar')->where('product_id', $product->id)->first();
                        $producttrans->name = $rs[2];
                        $producttrans->description = $rs[2];
                        $producttrans->locale = 'ar';
                        $producttrans->save();
                    }
                }
                if ($rs[8] != '') {
                    $exist_brand = \Modules\Brand\Entities\BrandTranslation::where('locale', 'ar')->where('name', $rs[8])->first();
                    if (!$exist_brand) {

                        $main = new \Modules\Brand\Entities\Brand();
                        $main->is_active = 1;
                        $main->slug = 'brand-' . $this->returnslug();
                        $main->save();

                        $product->brand_id = $main->id;
                        $product->save();

                        $main = new \Modules\Brand\Entities\BrandTranslation();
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
                    $allctaegories = \Modules\Category\Entities\CategoryTranslation::where('locale', 'ar')->get();
                    foreach ($allctaegories as $category) {
                        $this->savecategoryforproduct($product->id, $category->id);
                    }
                } else {
                    if ($rs[6] != '') {
// check if Main category exist
                        $exist_main_category = \Modules\Category\Entities\CategoryTranslation::where('locale', 'ar')->where('name', $rs[6])->first();
// Add new Main Category if not exist
                        if (!$exist_main_category) {
                            $main = new \Modules\Category\Entities\Category();
//                    $main->parent_id = 0;
                            $main->is_searchable = 1;
                            $main->is_active = 1;
                            $maxPosition = \Modules\Category\Entities\Category::max('position');
                            $newPosition = $maxPosition ? $maxPosition + 1 : 0;
                            $main->position = $newPosition;
                            $main->slug = 'categories-' . $this->returnslug();
                            $main->save();

                            $exist_main_category = $main->id;

//save in translations 
                            $main = new \Modules\Category\Entities\CategoryTranslation();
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
                    $exist_sub_category = \Modules\Category\Entities\CategoryTranslation::where('locale', 'ar')->where('name', $rs[7])->first();
// Add new Sub Category if not exist
                    if (!$exist_sub_category && $rs[7] != '') {
                        $sub = new \Modules\Category\Entities\Category();
                        $sub->parent_id = $exist_main_category;
                        $sub->is_searchable = 1;
                        $sub->is_active = 1;
                        $maxPosition = \Modules\Category\Entities\Category::max('position');
                        $newPosition = $maxPosition ? $maxPosition + 1 : 0;
                        $sub->position = $newPosition;
                        $sub->slug = 'categories-' . $this->returnslug();
                        $sub->save();
                        $exist_sub_category = $sub->id;

//save in translations 
                        $sub = new \Modules\Category\Entities\CategoryTranslation();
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

    public function returnslug() {
        $number = '';
        for ($i = 0; $i < 20; $i++) {
            $number .= mt_rand(0, 9);
        }
        return $number;
    }

    public function saveproductinmorethancategory($product, $category) {
        $this->savecategoryforproduct($product, $category);
        $parent = \Modules\Category\Entities\Category::where('id', $category)->first();
        if ($parent) {
            if ($parent->parent_id) {
                $this->savecategoryforproduct($product, $parent->parent_id);
                $moreparent = \Modules\Category\Entities\Category::where('id', $parent->parent_id)->first();
                if ($moreparent && $moreparent->parent_id) {
                    $this->savecategoryforproduct($product, $moreparent->parent_id);
                    $moremoreparent = \Modules\Category\Entities\Category::where('id', $moreparent->parent_id)->first();
                    if ($moremoreparent && $moremoreparent->parent_id) {
                        $this->savecategoryforproduct($product, $moremoreparent->parent_id);
                    }
                }
            }
        }
        return 1;
    }

    public function savecategoryforproduct($product, $category) {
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

    public function submitcreditcode($id, $name) {
        $partnershipcode = Cookie::get('partnershipcode');

        $lang = Config::get('app.locale');
        $nbk = [455014, 455015, 405843, 405871, 479098, 426083, 410124, 405853, 432423, 541313, 541318, 558883, 552050, 552277, 537790, 539819, 364318, 364205, 364289, 362345];
        $card = substr($name, 0, 6);
        if (!in_array($card, $nbk))
            return response()->json([
                        'status' => 2,
                        'message' => trans('user::auth.visitorloginerror')
//$lang ? 'رقم الCredit Number غير صحيح' : 'Credit card Number Is Not Valid',
            ]);
        Cookie::queue('partnershipcode', null, -1);
        Cookie::queue('brand_id', null, -1);
        $minutes = 60 * 240;
        Cookie::queue('partnershipcode', $id, $minutes);
        Cookie::queue('brand_id', $id, $minutes);
        session()->put('success', trans('user::auth.visitorloginsuccess'));
        return response()->json([
                    'status' => 1,
                    'message' => trans('user::auth.visitorloginsuccess'),
                    'url' => redirect('/')
                            ->withSuccess(trans('user::auth.visitorloginsuccess'))
        ]);
    }

    public function addnewpartner(UpdatePartner $request) {

        $brand = new \Modules\Brand\Entities\Brand();
        $brand->name = $request['name'];
        $brand->students_number = $request['students_number'];
        $brand->devices_number = $request['devices_number'];
        $brand->email = $request['email'];
        $brand->city = $request['city'];
        $brand->more_details = $request['more_details'];
        $brand->is_active = 0;
        $brand->save();
        if ($brand) {
            $msg = trans('admin::messages.partneradded');
            $msgs = $request['name'] . '<br>' . \Modules\Page\Entities\City::where('id', $request['city'])->first()['name'] . '<br>' . $request['email'] . '<br>' . $request['more_details'];
            Mail::send([], [], function (Message $message) use ($request, $msgs) {
                $sub = trans('admin::messages.partneraddednew');
                $message->subject($sub)
                        ->replyTo($request->email)
                        ->to(setting('store_email'))
                        ->setBody($msgs, 'text/html');
                ;
            });
        } else {
            $msg = trans('admin::messages.partnernotadded');
        }

        $brand->save();

        return back()->withSuccess($msg);
    }

    public function refundorderrequest($id) {
        $order = \Modules\Order\Entities\Order::where('id', $id)->first();
        if (!$id || $order->status == 'completed' || $order->status == 'refunded') {
            $msg = trans('admin::messages.refundrequestfail');
        } else {
            $order->status = 'refundrequest';
            $order->save();

            $status = new \Modules\Brand\Entities\Status();
            $status->prod_id = $id;
            $status->user = \Auth::user()->id;
            $status->status = 'refundrequest';
            $status->save();
            $msg = trans('admin::messages.refundrequestsuc');
        }
        return back()->withSuccess($msg);
    }

    public function updatepartners(\Illuminate\Http\Request $request) {
        $brand = \Modules\Brand\Entities\BrandUser::where('nums', $request['nums'])->where('brand_id', $request['brand_id'])->first();

        if ($brand) {
            $brand->user_id = $request['user_id'];
            $brand->status = '1';
            $msg = trans('admin::messages.partnersdone');
        } else {
            $old = \Modules\Brand\Entities\BrandUser::where('user_id', $request['user_id'])->first();
            if ($old)
                $old->delete();

            $brand = new \Modules\Brand\Entities\BrandUser();
            $brand->user_id = $request['user_id'];
            $brand->brand_id = $request['brand_id'];
            $brand->nums = $request['nums'];
            $brand->name = $request['fullname'];
            $msg = trans('admin::messages.partnerswait');
        }
        if (setting('enabled_source_accept')) {
            $brand->status = '1';
            $msg = trans('admin::messages.partnersdone');
        }
        $brand->save();

        return back()->withSuccess($msg);
    }
}
