<?php

namespace Modules\Order\Http\Requests;

use Modules\Support\Country;
use Illuminate\Validation\Rule;
use Modules\Payment\Facades\Gateway;
use Modules\Core\Http\Requests\Request;
use Modules\Shipping\Facades\ShippingMethod;

class StoreOrderRequest extends Request {

    /**
     * Available attributes.
     *
     * @var string
     */
    protected $availableAttributes = 'checkout::attributes';

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        $Gateways = Gateway::names();
        array_push($Gateways, "knet");
        array_push($Gateways, "nbk");
        return [
            'customer_email' => ['required', 'email', $this->emailUniqueRule()],
            'customer_phone' => 'required|numeric',
            'billing.first_name' => 'required',
            'billing.last_name' => 'required',
            'billing.address_1' => 'required',
//            'billing.floor' => 'required',
//            'billing.zip' => 'required',
//            'billing.region' => 'required',
//            /////////////////////////////////////
//            'billing.block' => 'required',
//            'billing.street' => 'required',
////            'billing.avenue' => 'required',
//            'billing.building' => 'required',
//            'billing.floor' => 'required',
//            'billing.flat' => 'required',
            /////////////////////////////////////
            'billing.country' => ['required', Rule::in(Country::supportedCodes())],
//            'billing.state' => 'required',
//            'create_an_account' => 'boolean',
            'password' => 'required_if:create_an_account,1',
            'ship_to_different_address' => 'boolean',
            'shipping.first_name' => 'required_if:ship_to_a_different_address,1',
            'shipping.last_name' => 'required_if:ship_to_a_different_address,1',
            'shipping.address_1' => 'required_if:ship_to_a_different_address,1',
//            'shipping.city' => 'required_if:ship_to_a_different_address,1',
//            'shipping.region' => 'required_if:ship_to_a_different_address,1',
            //////////////////////////
//            'shipping.block' => 'required_if:ship_to_a_different_address,1',
//            'shipping.street' => 'required_if:ship_to_a_different_address,1',
//            'shipping.avenue' => 'required_if:ship_to_a_different_address,1',
//            'shipping.building' => 'required_if:ship_to_a_different_address,1',
//            'shipping.floor' => 'required_if:ship_to_a_different_address,1',
//            'shipping.flat' => 'required_if:ship_to_a_different_address,1',
            ///////////////////////////////////////
//            'shipping.zip' => 'required_if:ship_to_a_different_address,1',
            'shipping.country' => ['required_if:ship_to_a_different_address,1', Rule::in(Country::supportedCodes())],
//            'shipping.state' => 'required_if:ship_to_a_different_address,1',
            'payment_method' => ['required', Rule::in($Gateways)],
            'shipping_method' => ['required', Rule::in(ShippingMethod::names())],
            'terms_and_conditions' => 'accepted',
        ];
    }

    private function emailUniqueRule() {
        return $this->create_an_account ? Rule::unique('users', 'email') : null;
    }

}
