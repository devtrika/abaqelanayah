<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class SignVisitor extends Request {

    /**
     * Available attributes.
     *
     * @var string
     */

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        return [
            'partnershipcode' => 'required',
            'card_code' => 'required'
        ];
    }


}
