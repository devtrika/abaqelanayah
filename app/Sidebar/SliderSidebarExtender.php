<?php

namespace App\Sidebar;

use Maatwebsite\Sidebar\Item;
use Maatwebsite\Sidebar\Menu;
use Maatwebsite\Sidebar\Group;
use App\Sidebar\BaseSidebarExtender;

class SliderSidebarExtender extends BaseSidebarExtender
{
    public function extend(Menu $menu)
    {
        $menu->group(trans('admin::sidebar.system'), function (Group $group) {
            $group->item(trans('admin::sidebar.appearance'), function (Item $item) {
                $item->route('admin.sliders.index');
                $item->item(trans('slider::sliders.sliders'), function (Item $item) {
                    $item->weight(5);
                    $item->route('admin.sliders.index');
                    $item->authorize(
                        $this->auth->hasAccess('admin.sliders.index')
                    );
                });
            });
        });
    }
}
