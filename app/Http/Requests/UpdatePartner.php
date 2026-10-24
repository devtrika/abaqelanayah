<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class UpdatePartner extends Request {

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
            'name' => 'required',
            'students_number' => 'required',
            'devices_number' => 'required',
            'email' => 'required',
            'city' => 'required',
        ];
    }


}
