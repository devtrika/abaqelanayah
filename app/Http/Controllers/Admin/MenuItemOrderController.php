<?php

namespace App\Http\Controllers\Admin;

use App\Services\MenuItemOrdener;

class MenuItemOrderController
{
    /**
     * Update the specified resource in storage.
     *
     * @param \App\Services\MenuItemOrdener $ordener
     * @return void
     */
    public function update(MenuItemOrdener $ordener)
    {
        $ordener->order(request()->json()->all());
    }
}
