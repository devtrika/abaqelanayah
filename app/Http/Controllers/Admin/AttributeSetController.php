<?php

namespace App\Http\Controllers\Admin;

use App\Traits\HasCrudActions;
use App\Models\AttributeSet;
use App\Http\Requests\SaveAttributeSetRequest;

class AttributeSetController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = AttributeSet::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'attribute::attribute_sets.attribute_set';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.attribute_sets';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveAttributeSetRequest::class;
}
