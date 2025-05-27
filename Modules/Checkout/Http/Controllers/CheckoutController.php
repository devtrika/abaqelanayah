<?php

namespace Modules\Checkout\Http\Controllers;

use Exception;
use Modules\Support\Country;
use Modules\Cart\Facades\Cart;
use Modules\Page\Entities\Page;
use Illuminate\Routing\Controller;
use Modules\Payment\Facades\Gateway;
use Modules\User\Services\CustomerService;
use Modules\Checkout\Services\OrderService;
use Modules\Order\Http\Requests\StoreOrderRequest;
use Modules\Checkout\Events\OrderPlaced;

class CheckoutController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware(['cart_not_empty', 'check_stock', 'check_coupon_usage_limit']);
    }

    public function sign($params) {
        return signData(buildDataToSign($params), '2e69aa54fb1c4e2782596f72d9aea123181dfe1ae8234232a6e0b6220477cb211139cbf72c064a64a342a922e56d77a4a5825f94951840c482c9b335e78f5121e4d9193c08464a5f97b08da146ab85c038dfdbaf5cfd4fc881e365648945f590e1933c05f65747bc82e54816508d9c9144034cc01ed84152a2d83fd518978156');
    }

    public function signData($data, $secretKey) {
        return base64_encode(hash_hmac('sha256', $data, $secretKey, true));
    }

    public function buildDataToSign($params) {
        $signedFieldNames = explode(",", $params["signed_field_names"]);
        foreach ($signedFieldNames as $field) {
            $dataToSign[] = $field . "=" . $params[$field];
        }
        return commaSeparate($dataToSign);
    }

    public function commaSeparate($dataToSign) {
        return implode(",", $dataToSign);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {


        $cart = Cart::instance();
        $countries = Country::supported();
        $gateways = Gateway::all();
        $termsPageURL = Page::urlForPage(setting('storefront_terms_page'));

        return view('public.checkout.create', compact('cart', 'countries', 'gateways', 'termsPageURL'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Modules\Order\Http\Requests\StoreOrderRequest $request
     * @param \Modules\User\Services\CustomerService $customerService
     * @param \Modules\Checkout\Services\OrderService $orderService
     * @return \Illuminate\Http\Response
     */
    public function store(StoreOrderRequest $request, CustomerService $customerService, OrderService $orderService) {
        if (auth()->guest() && $request->create_an_account) {
            $customerService->register($request)->login();
        }


        $order = $orderService->create($request);
        $order->print = uniqid();
        $order->save();
        if ($request->payment_method == 'knet') {
            $order->deleted_at = '2020-08-17 04:42:47';
            $order->save();
            try {
                $orderprds = \Modules\Order\Entities\OrderProduct::where('order_id', $order->id)->get();
                $products = [];
                foreach ($orderprds as $prd) {
                    array_push($products, (object) [
//                                "ProductId" => null,
                                "ItemName" => $prd->product->name,
                                "Quantity" => $prd->qty,
                                "UnitPrice" => $prd->unit_price->amount()
                    ]);
                }

                array_push($products, (object) [
//                            "ProductId" => null,
                            "ItemName" => $order->shipping_method,
                            "Quantity" => 1,
                            "UnitPrice" => $order->shipping_cost->amount()
                ]);
                array_push($products, (object) [
//                            "ProductId" => null,
                            "ItemName" => trans('coupon::coupons.coupon'),
                            "Quantity" => 1,
                            "UnitPrice" => '-' . $order->discount->amount()
                ]);

                $username = setting('knet_user');
                $password = setting('knet_pass');
//                $curl = curl_init();
//                curl_setopt($curl, CURLOPT_URL, 'https://apitest.myfatoorah.com/Token');
//                curl_setopt($curl, CURLOPT_POST, 1);
//                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
//                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
//                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
//                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query(array('grant_type' => 'password', 'username' => $username, 'password' => $password)));
//                $result = curl_exec($curl);
//                $info = curl_getinfo($curl);
//                curl_close($curl);
//                $json = json_decode($result, true);
//
//                if (isset($json['access_token']) && !empty($json['access_token'])) {
//                    $access_token = $json['access_token'];
//                } else {
//                    $access_token = '';
//                }
//                if (isset($json['token_type']) && !empty($json['token_type'])) {
//                    $token_type = $json['token_type'];
//                } else {
//                    $token_type = '';
//                }
//                dd(4,$token_type);
//                //live token
//                $access_token = "PdE0BHdsopQc1a01-jizjexiM1MigNl6J2bUQmkTyuGvK3MsJ62rNn4Myc4tQCTVAIqUEWfCyHLZ0Ow7T-RO2g47fYzy5liNggOXAUw00ERJKSAj187hXwO8z_KVTO52q3PoBaQKn_IjBN2m6mjET28F2WoFEgY2tIQG5VVUPNcEwHs3AoDw7LD5MLv3244csJMz-9vyDnnp0mUuGVF3YPUT1dPpSgbQpOP7qz3qpAzsZHP284uMeODk83fcoJXGbtn_FCSN2i9GCjRtx1DwuRqZiZwR2pqDXzMBaSZBm0jSfEkHDynOaPUE8MyTDMiMBin3OtxbiiHXi6Z0KZeqPyqLlzEFLsAhkjuCKNuL-2qB-Noc9dsHsZIfKjy05iYzpNb_ky2XgQvyfVava8TuiX6fbWB_xkVLbgbTPnYmT4xm6LVh33ILnP6gAAYsQQQ0NEn1mZkYO8kUTtITCeFV4SuNem1X5pMVKFq3mIxl7_UDayvrUL_c6KY-_DzcSCnwt7-DY3H78Clavgyou9pYaWU3qYWWyYigvUDCgs2qKgblI3jMVpLBpjKpHgqUiVT-CCmSUJP5q5qP61LJeea4Nd2d7M0IVCA7CYnDVlcnvxt02zA3_I89sXoUCzhfpI0VQjDWnXeA9qlmjFi3kyEALjgZcq7nHKG0cpnQQmTxBcnMYi5XIXbbk9iTdjI_WCW2aNMAdD9MW1jXZLdZ5Ynf9vgglt_3RIFVBjTAig6NuE_NKcey";
//              //test token
                $access_token = "rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL";
//                  if (isset($json['access_token']) && !empty($json['access_token'])) {
                $t = time();

                $name = $order->customer_first_name . ' ' . $order->customer_last_name;
                $phone = $request->customer_phone ?? '12345678';

                $post_string = json_encode([
                    "InvoiceValue" => $order->total->amount(),
                    "CustomerName" => $name,
                    "NotificationOption" => "LNK",
                    "CustomerMobileCountryCode" => "966",
                    "CustomerMobile" => $phone,
                    "CustomerEmail" => $request->customer_email,
                    "CustomerReference" => (string) $t,
                    "DisplayCurrencyIso" => "SAR",
                    "InvoiceItems" => $products,
                    "CallBackUrl" => url('knetsuc') . '?order_id=' . $order->id,
                    "ErrorUrl" => url('knetfail'). '?order_id=' . $order->id,
                    "Language" => "ar",
                    "ExpiryDate" => date('Y-m-d\TH:i:s.000\Z', strtotime('+1 day'))
                ]);

                $curl = curl_init();
//                https://api-sa.myfatoorah.com/v2/SendPayment
                curl_setopt($curl, CURLOPT_URL, "https://apitest.myfatoorah.com/v2/SendPayment");
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $post_string);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Authorization: Bearer $access_token",
                    "Content-Type: application/json"
                ]);

                $response = curl_exec($curl);
                // curl_close($curl);

                $json = json_decode($response, true);
//                dd()
//                return response()->json([
//                    'redirectUrl' => $json['Data']['InvoiceURL'],
//                ]);
//                $RedirectUrl = $json1['RedirectUrl'];
//                $ref_Ex = explode('/', $RedirectUrl);
//                $referenceId = $ref_Ex[4];
                curl_close($curl);
                return response()->json([
                            'redirectUrl' => $json['Data']['InvoiceURL'],
                ]);
                return redirect($RedirectUrl);
//                } else {
//                    $orderService->delete($order);
//                    return back()->withInput()->withError('حدث خطأ');
//                }
            } catch (Exception $e) {
                $orderService->delete($order);

                return response()->json([
                            'message' => $e->getMessage(),
                                ], 403);
            }
        } elseif ($request->payment_method == 'nbk') {
            $order->deleted_at = '2020-08-17 04:42:47';
            $order->save();

            $orderprds = \Modules\Order\Entities\OrderProduct::where('order_id', $order->id)->get();
            $products = [];
            $iloop = 0;
            $params = [];
            $amount = 0;
            foreach ($orderprds as $prd) {
                $params['item_' . $iloop . '_name'] = $prd->product->name;
                $params['item_' . $iloop . '_quantity'] = $prd->qty;
                $params['item_' . $iloop . '_sku'] = $prd->product->sku;
                $params['item_' . $iloop . '_unitPrice'] = $prd->unit_price->amount();
                $iloop++;
                $amount += $prd->unit_price->amount();
            }
            //for shiping Method
            $params['item_' . $iloop . '_name'] = $order->shipping_method;
            $params['item_' . $iloop . '_quantity'] = 1;
            $params['item_' . $iloop . '_sku'] = 0;
            $params['item_' . $iloop . '_unitPrice'] = $order->shipping_cost->amount();
            $iloop++;
            $amount += $order->shipping_cost->amount();
//            for cupon code
            $params['item_' . $iloop . '_name'] = trans('coupon::coupons.coupon');
            $params['item_' . $iloop . '_quantity'] = 1;
            $params['item_' . $iloop . '_sku'] = 0;
            $params['item_' . $iloop . '_unitPrice'] = '-' . $order->discount->amount();
            $iloop++;
            $amount -= $order->discount->amount();

            $params['SECRET_KEY'] = '2e69aa54fb1c4e2782596f72d9aea123181dfe1ae8234232a6e0b6220477cb211139cbf72c064a64a342a922e56d77a4a5825f94951840c482c9b335e78f5121e4d9193c08464a5f97b08da146ab85c038dfdbaf5cfd4fc881e365648945f590e1933c05f65747bc82e54816508d9c9144034cc01ed84152a2d83fd518978156';
            $params['access_key'] = 'bca607c55a9537c59207e2b2beb310f0';
            $params['profile_id'] = '68D53A87-D06B-4948-8D1F-91DE8E0D39B0';
            $params['merchant_id'] = 'nbk_lilledotcom';
            $params['transaction_uuid'] = uniqid();
            $params['signed_field_names'] = 'access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency';
            $params['unsigned_field_names'] = '';
            $params['reference_number'] = time() * 1000;
            $params['signed_date_time'] = gmdate("Y-m-d\TH:i:s\Z");
            $lang = \App::getLocale();
            $params['locale'] = $lang;
            $params['transaction_type'] = 'sale';
            $params['currency'] = 'kwd';
            $params['submit'] = 'submit';
            $params['amount'] = $amount;
            $phone = $request->customer_phone ? $request->customer_phone : '12345678';
            $params['bill_to_forename'] = $order->customer_first_name;
            $params['bill_to_surname'] = $order->customer_last_name;
            $params['bill_to_phone'] = $phone;
            $params['bill_to_email'] = $request->customer_email;
            $params['ship_to_forename'] = $order->customer_first_name;
            $params['ship_to_surname'] = $order->customer_last_name;
            $params['ship_to_phone'] = $phone;
            $params['ship_to_email'] = $request->customer_email;

            $signedFieldNames = explode(",", $params["signed_field_names"]);
            foreach ($signedFieldNames as $field) {
                $dataToSign[] = $field . "=" . $params[$field];
            }
            $datas = implode(",", $dataToSign);
            $sign = base64_encode(hash_hmac('sha256', $datas, $params['SECRET_KEY'], true));
            $params['signature'] = $sign;
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'https://testsecureacceptance.cybersource.com/pay');
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $params);
            $result = curl_exec($curl);
            $url = url('/nbk/' . $order->print);
            return response()->json([
                        'redirectUrl' => $url,
            ]);
        } else {
            Cart::reduceStock();
            $gateway = Gateway::get($request->payment_method);

            try {
                $response = $gateway->purchase($order, $request);
            } catch (Exception $e) {
                $orderService->delete($order);

                return response()->json([
                            'message' => $e->getMessage(),
                                ], 403);
            }

            return response()->json($response);
        }
    }

    public function knetsuc(\Illuminate\Http\Request $request) {
        dd($request);
        $username = setting('knet_user');
        $password = setting('knet_pass');
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, 'https://apitest.myfatoorah.com/Token');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query(array('grant_type' => 'password', 'username' => $username, 'password' => $password)));
        $result = curl_exec($curl);
        $error = curl_error($curl);
        $info = curl_getinfo($curl);
        curl_close($curl);
        $json = json_decode($result, true);
        $access_token = $json['access_token'];
        $token_type = $json['token_type'];
        if (isset($_GET['paymentId'])) {
            $id = $_GET['paymentId'];
        }

        $url = 'https://apitest.myfatoorah.com/ApiInvoices/Transaction/' . $id;
        $soap_do1 = curl_init();
        curl_setopt($soap_do1, CURLOPT_URL, $url);
        curl_setopt($soap_do1, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($soap_do1, CURLOPT_TIMEOUT, 10);
        curl_setopt($soap_do1, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($soap_do1, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($soap_do1, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($soap_do1, CURLOPT_POST, false);
        curl_setopt($soap_do1, CURLOPT_POST, 0);
        curl_setopt($soap_do1, CURLOPT_HTTPGET, 1);
        curl_setopt($soap_do1, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8', 'Accept: application/json', 'Authorization: Bearer ' . $access_token));
        $result_in = curl_exec($soap_do1);
        $err_in = curl_error($soap_do1);
        $file_contents = htmlspecialchars(curl_exec($soap_do1));
        curl_close($soap_do1);
        $getRecorById = json_decode($result_in, true);

        $str_arr = explode(",", $getRecorById['ApiCustomFileds']);

        $order = \Modules\Order\Entities\Order::withTrashed()->find($str_arr[0]);

        $order->deleted_at = NULL;
        $order->save();
        Cart::reduceStock();
        event(new OrderPlaced($order));

//        $order = \Modules\Order\Entities\Order::where('id', $str_arr[0])->first();
//        $order->status = 'processing';
//        $order->save();


        session()->put('placed_order', $order);
        $order->storeKnetTransaction($getRecorById);

        //  Cart::clear();
        return redirect('checkout/complete')->withSuccess(trans('admin::messages.payment_sucessfully'));
        return back()->withInput()->withError("تمت عمليه الدفع بنجاح");
    }

    public function knetfail(\Illuminate\Http\Request $request) {
        dd($request);
        //live token
//                $access_token = "PdE0BHdsopQc1a01-jizjexiM1MigNl6J2bUQmkTyuGvK3MsJ62rNn4Myc4tQCTVAIqUEWfCyHLZ0Ow7T-RO2g47fYzy5liNggOXAUw00ERJKSAj187hXwO8z_KVTO52q3PoBaQKn_IjBN2m6mjET28F2WoFEgY2tIQG5VVUPNcEwHs3AoDw7LD5MLv3244csJMz-9vyDnnp0mUuGVF3YPUT1dPpSgbQpOP7qz3qpAzsZHP284uMeODk83fcoJXGbtn_FCSN2i9GCjRtx1DwuRqZiZwR2pqDXzMBaSZBm0jSfEkHDynOaPUE8MyTDMiMBin3OtxbiiHXi6Z0KZeqPyqLlzEFLsAhkjuCKNuL-2qB-Noc9dsHsZIfKjy05iYzpNb_ky2XgQvyfVava8TuiX6fbWB_xkVLbgbTPnYmT4xm6LVh33ILnP6gAAYsQQQ0NEn1mZkYO8kUTtITCeFV4SuNem1X5pMVKFq3mIxl7_UDayvrUL_c6KY-_DzcSCnwt7-DY3H78Clavgyou9pYaWU3qYWWyYigvUDCgs2qKgblI3jMVpLBpjKpHgqUiVT-CCmSUJP5q5qP61LJeea4Nd2d7M0IVCA7CYnDVlcnvxt02zA3_I89sXoUCzhfpI0VQjDWnXeA9qlmjFi3kyEALjgZcq7nHKG0cpnQQmTxBcnMYi5XIXbbk9iTdjI_WCW2aNMAdD9MW1jXZLdZ5Ynf9vgglt_3RIFVBjTAig6NuE_NKcey";
//              //test token
        $access_token = "rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL";

        $token_type = $json['token_type'];
        if (isset($_GET['paymentId'])) {
            $id = $_GET['paymentId'];
        }

        $url = 'https://apitest.myfatoorah.com/ApiInvoices/Transaction/' . $id;
        $soap_do1 = curl_init();
        curl_setopt($soap_do1, CURLOPT_URL, $url);
        curl_setopt($soap_do1, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($soap_do1, CURLOPT_TIMEOUT, 10);
        curl_setopt($soap_do1, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($soap_do1, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($soap_do1, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($soap_do1, CURLOPT_POST, false);
        curl_setopt($soap_do1, CURLOPT_POST, 0);
        curl_setopt($soap_do1, CURLOPT_HTTPGET, 1);
        curl_setopt($soap_do1, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8', 'Accept: application/json', 'Authorization: Bearer ' . $access_token));
        $result_in = curl_exec($soap_do1);
        $err_in = curl_error($soap_do1);
        $file_contents = htmlspecialchars(curl_exec($soap_do1));
        curl_close($soap_do1);
        $getRecorById = json_decode($result_in, true);

        $str_arr = explode(",", $getRecorById['ApiCustomFileds']);

//        $order = \Illuminate\Support\Facades\DB::table('orders')->where('id', $str_arr[0]);
//
//        $order->delete();
        return redirect('/checkout')->withInput()->withError(trans('admin::messages.payment_fail'));
    }

    public function nbkback(\Illuminate\Http\Request $request) {

        if ($request['decision'] == 'ACCEPT') {
            $orderid = $request['req_transaction_uuid'];
            $order = \Modules\Order\Entities\Order::withTrashed()->where('print', $orderid)->first();
            $order->deleted_at = NULL;
            $order->save();
            Cart::reduceStock();
            event(new OrderPlaced($order));
            session()->put('placed_order', $order);
            $order->storenbkTransaction($order['id']);
            return redirect('checkout/complete')->withSuccess(trans('admin::messages.payment_sucessfully'));
        }
        return redirect('/checkout')->withInput()->withError(trans('admin::messages.payment_fail'));
    }
}
