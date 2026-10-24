<?php

namespace App\Sidebar;

use Maatwebsite\Sidebar\Item;
use Maatwebsite\Sidebar\Menu;
use Maatwebsite\Sidebar\Group;
use App\Sidebar\BaseSidebarExtender;

class MediaSidebarExtender extends BaseSidebarExtender
{
    public function extend(Menu $menu)
    {
        $menu->group(trans('admin::sidebar.content'), function (Group $group) {
            $group->item(trans('media::media.media'), function (Item $item) {
                $item->weight(30);
                $item->icon('fa fa-camera');
                $item->route('admin.media.index');
                $item->authorize(
                    $this->auth->hasAccess('admin.media.index')
                );
            });
        });
    }
}
