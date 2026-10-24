<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Services\CategoryTreeUpdater;
use App\Http\Responses\CategoryTreeResponse;

class CategoryTreeController
{
    /**
     * Display category tree in json.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::withoutGlobalScope('active')
            ->orderByRaw('-position DESC')
            ->get();

        return new CategoryTreeResponse($categories);
    }

    /**
     * Update category tree in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        CategoryTreeUpdater::update(request('category_tree'));

        return trans('category::messages.category_order_saved');
    }
}
