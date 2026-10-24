<?php

namespace App\Http\Controllers\Website;

use App\Models\FlashSale;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Http\Requests\UpdatePartner;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Config;
use Illuminate\Support\Facades\Cookie;

class FlashSaleProductController {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function nbk($order) {
        return view('website.layout.nbk', compact('order'));
    }

    public function index() {
        return FlashSale::active()->products->map->clean();
    }

    public function partnerregistration() {
        return view('website.auth.partner-registration.partner-registration');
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

        $brand = new \App\Models\Brand();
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
            $msgs = collect([
                $request['name'],
                optional(\App\Models\City::find($request['city']))->name,
                $request['email'],
                $request['more_details'],
            ])->map(function ($line) {
                return e($line);
            })->implode('<br>');
            Mail::send([], [], function (Message $message) use ($request, $msgs) {
                $sub = trans('admin::messages.partneraddednew');
                $message->subject($sub)
                        ->replyTo($request->email)
                        ->to(setting('store_email'))
                        ->html($msgs);
            });
        } else {
            $msg = trans('admin::messages.partnernotadded');
        }

        $brand->save();

        return back()->withSuccess($msg);
    }

    public function refundorderrequest($id) {
        $order = \App\Models\Order::where('id', $id)
                ->where('customer_id', auth()->id())
                ->first();
        if (!$order || $order->status == 'completed' || $order->status == 'refunded') {
            $msg = trans('admin::messages.refundrequestfail');
        } else {
            $order->status = 'refundrequest';
            $order->save();

            $status = new \App\Models\Status();
            $status->prod_id = $id;
            $status->user = auth()->id();
            $status->status = 'refundrequest';
            $status->save();
            $msg = trans('admin::messages.refundrequestsuc');
        }
        return back()->withSuccess($msg);
    }

    public function updatepartners(\Illuminate\Http\Request $request) {
        $request->merge(['user_id' => auth()->id()]);

        $brand = \App\Models\BrandUser::where('nums', $request['nums'])->where('brand_id', $request['brand_id'])->first();

        if ($brand) {
            $brand->user_id = $request['user_id'];
            $brand->status = '1';
            $msg = trans('admin::messages.partnersdone');
        } else {
            $old = \App\Models\BrandUser::where('user_id', $request['user_id'])->first();
            if ($old)
                $old->delete();

            $brand = new \App\Models\BrandUser();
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
