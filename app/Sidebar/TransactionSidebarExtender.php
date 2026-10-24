<?php

namespace App\Sidebar;

use Maatwebsite\Sidebar\Item;
use Maatwebsite\Sidebar\Menu;
use Maatwebsite\Sidebar\Group;
use App\Sidebar\BaseSidebarExtender;

class TransactionSidebarExtender extends BaseSidebarExtender
{
    public function extend(Menu $menu)
    {
        $menu->group(trans('admin::sidebar.content'), function (Group $group) {
            $group->item(trans('admin::sidebar.sales'), function (Item $item) {
                $item->item(trans('transaction::transactions.transactions'), function (Item $item) {
                    $item->weight(10);
                    $item->route('admin.transactions.index');
                    $item->authorize(
                        $this->auth->hasAccess('admin.transactions.index')
                    );
                });
            });
        });
    }
}
