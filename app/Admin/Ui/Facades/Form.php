<?php

namespace App\Admin\Ui\Facades;

use Illuminate\Support\Facades\Facade;
use App\Admin\Ui\Form as FormBuilder;

class Form extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return FormBuilder::class;
    }
}
