<?php

namespace App\Sidebar;

use Maatwebsite\Sidebar\Item;
use Maatwebsite\Sidebar\Menu;
use Maatwebsite\Sidebar\Group;
use App\Sidebar\BaseSidebarExtender;

class OptionSidebarExtender extends BaseSidebarExtender
{
    public function extend(Menu $menu)
    {
        $menu->group(trans('admin::sidebar.content'), function (Group $group) {
            $group->item(trans('product::sidebar.products'), function (Item $item) {
                $item->item(trans('option::sidebar.options'), function (Item $item) {
                    $item->weight(25);
                    $item->route('admin.options.index');
                    $item->authorize(
                        $this->auth->hasAccess('admin.options.index')
                    );
                });
            });
        });
    }
}
