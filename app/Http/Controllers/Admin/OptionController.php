<?php

namespace App\Http\Controllers\Admin;

use App\Models\Option;
use App\Traits\HasCrudActions;
use App\Http\Requests\SaveOptionRequest;

class OptionController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = Option::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'option::options.option';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.options';

    /**
     * Form requests for the resource.
     *
     * @var array|string
     */
    protected $validation = SaveOptionRequest::class;
}
