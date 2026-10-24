<?php

namespace App\Admin;

use App\Admin\Ui\Tab;
use App\Admin\Ui\Tabs;

class ReviewProductTabsExtender
{
    public function extend(Tabs $tabs)
    {
        $tabs->group('advanced_information')
            ->add($this->reviews());
    }

    private function reviews()
    {
        if (! request()->routeIs('admin.products.edit')) {
            return;
        }

        return tap(new Tab('reviews', trans('review::reviews.tabs.products.reviews')), function (Tab $tab) {
            $tab->weight(50);
            $tab->view('admin.products.tabs.reviews');
        });
    }
}
