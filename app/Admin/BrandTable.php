<?php

namespace App\Admin;

use App\Admin\Ui\AdminTable;
use App\Models\Brand;

class BrandTable extends AdminTable
{
    /**
     * Make table response for the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function make()
    {
        return $this->newTable()
            ->addColumn('logo', function (Brand $brand) {
                return view('admin.partials.table.image', [
                    'file' => $brand->logo,
                ]);
            });
    }
}
