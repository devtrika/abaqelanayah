<?php

namespace Modules\User\Http\Requests;

use Modules\Core\Http\Requests\Request;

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
