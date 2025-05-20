<?php

namespace Modules\User\Admin;

use Modules\Admin\Ui\AdminTable;

class UserTable extends AdminTable
{
    /**
     * Raw columns that will not be escaped.
     *
     * @var array
     */
    protected $rawColumns = ['last_login'];

    /**
     * Make table response for the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function make()
    {
        return $this->newTable()
            ->editColumn('last_login', function ($user) {
                return view('admin::partials.table.date')->with('date', $user->last_login);
            })->addColumn('cutomercode', function ($user) {
                return $user->customercode;
            })->addColumn('membershipcode', function ($user) {
                $code = \Modules\Brand\Entities\BrandUser::where('user_id',$user['id'])->first();
                if($code){
                    return $code['nums'];
                }
                return '';
            })->addColumn('partner', function ($user) {
                $code = \Modules\Brand\Entities\BrandUser::where('user_id',$user['id'])->first();
                if($code){
                    $partner = \Modules\Brand\Entities\Brand::where('id',$code['brand_id'])->first();
                    return $partner['name'];
                }
                return '';
            })
            ;
    }
}
