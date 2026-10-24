<?php

namespace App\Admin;

use App\Admin\Ui\Tab;
use App\Admin\Ui\Tabs;

class TagTabs extends Tabs
{
    public function make()
    {
        $this->group('tag_information', trans('tag::tags.tabs.group.tag_information'))
            ->active()
            ->add($this->general());
    }

    private function general()
    {
        return tap(new Tab('general', trans('tag::tags.tabs.general')), function (Tab $tab) {
            $tab->active();
            $tab->weight(5);
            $tab->fields(['name']);
            $tab->view('admin.tags.tabs.general');
        });
    }
}
