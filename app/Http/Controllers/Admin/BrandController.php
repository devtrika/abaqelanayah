<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Traits\HasCrudActions;
use App\Http\Requests\SaveBrandRequest;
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
    protected $viewPath = 'admin.brands';

    /**
     * Form requests for the resource.
     *
     * @var array
     */
    protected $validation = SaveBrandRequest::class;

    public function accept($id) {
        $deletes = \App\Models\BrandUser::where('id', $id)->first();
        $deletes->status = '1';
        $deletes->save();
        return back()->with('success', trans('account::messages.profile_updated'));
    }

    public function notaccept($id) {
        $deletes = \App\Models\BrandUser::where('id', $id)->first();
        $deletes->status = '2';
        $deletes->save();
        return back()->with('success', trans('account::messages.profile_updated'));
    }

    public function deletes($id) {
        $deletes = \App\Models\BrandUser::where('id', $id)->first();
        $deletes->deleted_at = '1';
        $deletes->status = '2';
        $deletes->save();
        return back()->with('success', trans('admin::messages.resource_deleted'));
    }

  

}
