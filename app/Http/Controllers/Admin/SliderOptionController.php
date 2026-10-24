<?php

namespace App\Http\Controllers\Admin;

use App\Traits\HasCrudActions;
use Modules\Slider\Entities\SliderOption;
use App\Http\Requests\SaveSliderOptionRequest;

class SliderOptionController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = SliderOption::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'slider::slider_options.slider_option';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.slider_options';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveSliderOptionRequest::class;
}
