<?php

namespace App\Listeners;

use App\Models\SearchTerm;
use App\Events\ShowingProductList;

class StoreSearchTerm
{
    /**
     * Handle the event.
     *
     * @param \App\Events\ShowingProductList $event
     * @return void
     */
    public function handle(ShowingProductList $event)
    {
        if (! request()->filled('query')) {
            return;
        }

        SearchTerm::updateOrCreate(
            ['term' => request('query')],
            ['results' => $event->products->count()]
        )->increment('hits');
    }
}
