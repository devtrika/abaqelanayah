<?php

namespace Modules\Brand\Http\Controllers\Admin;

use Modules\Brand\Entities\Brand;
use Modules\Admin\Traits\HasCrudActions;
use Modules\Brand\Http\Requests\SaveBrandRequest;
use Illuminate\Http\Request;

class BrandController {

    use HasCrudActions;

    /**
     * Model for the resource.
     *
     * @var string
     */
    protected $model = Brand::class;

    /**
     * Label of the resource.
     *
     * @var string
     */
    protected $label = 'brand::brands.brand';

    /**
     * View path of the resource.
     *
     * @var string
     */
    protected $viewPath = 'brand::admin.brands';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveBrandRequest::class;

    public function accept($id) {
        $deletes = \Modules\Brand\Entities\BrandUser::where('id', $id)->first();
        $deletes->status = '1';
        $deletes->save();
        return back()->with('success', trans('account::messages.profile_updated'));
    }

    public function notaccept($id) {
        $deletes = \Modules\Brand\Entities\BrandUser::where('id', $id)->first();
        $deletes->status = '2';
        $deletes->save();
        return back()->with('success', trans('account::messages.profile_updated'));
    }

    public function deletes($id) {
        $deletes = \Modules\Brand\Entities\BrandUser::where('id', $id)->first();
        $deletes->deleted_at = '1';
        $deletes->status = '2';
        $deletes->save();
        return back()->with('success', trans('admin::messages.resource_deleted'));
    }

  

}
