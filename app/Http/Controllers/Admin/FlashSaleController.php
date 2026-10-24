<?php

namespace App\Http\Controllers\Admin;

use App\Traits\HasCrudActions;
use App\Models\FlashSale;
use App\Http\Requests\SaveFlashSaleRequest;

class FlashSaleController
{
    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = FlashSale::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'flashsale::flash_sales.flash_sale';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'admin.flash_sales';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveFlashSaleRequest::class;
}
