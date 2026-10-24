<?php

namespace App\Reports;

use App\Models\SearchTerm;

class SearchReport extends Report
{
    protected $filters = [];

    protected function view()
    {
        return 'admin.reports.search_report.index';
    }

    public function query()
    {
        return SearchTerm::orderByDesc('hits')
            ->when(request()->has('keyword'), function ($query) {
                $query->where('term', 'LIKE', request('keyword') . '%');
            });
    }
}
