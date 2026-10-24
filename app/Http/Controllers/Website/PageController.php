<?php

namespace App\Http\Controllers\Website;

use App\Models\Page;
use App\Models\File;

class PageController
{
    /**
     * Display page for the slug.
     *
     * @param string $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $logo = File::findOrNew(setting('storefront_header_logo'))->path;
        $page = Page::where('slug', $slug)->firstOrFail();

        return view('website.pages.show', compact('page', 'logo'));
    }
}
