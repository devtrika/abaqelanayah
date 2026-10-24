<?php

namespace App\Http\Controllers\Website;

use App\Support\State;

class CountryStateController
{
    /**
     * Display a listing of the resource.
     *
     * @param string $countryCode
     * @return \Illuminate\Http\Response
     */
    public function index($countryCode)
    {
        $states = State::get($countryCode);

        return response()->json($states);
    }
}
