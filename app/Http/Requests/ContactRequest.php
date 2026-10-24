<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class ContactRequest extends Request
{
    protected $availableAttributes = 'contact::attributes';

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => ['required', 'email'],
            'subject' => ['required'],
            'message' => ['required'],
            'phone' => ['required'],
            'type' => ['required'],
            'captcha' => ['required', 'captcha'],
        ];
    }
}
