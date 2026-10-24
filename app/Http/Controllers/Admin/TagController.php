<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use App\Traits\HasCrudActions;
use App\Http\Requests\SaveTagRequest;

class TagController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = Tag::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'tag::tags.tag';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.tags';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveTagRequest::class;
}
