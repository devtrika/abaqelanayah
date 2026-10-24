<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class FileManagerController
{
    /**
     * Display a listing of the resource..
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $type = request('type');

        return view('admin.file_manager.index', compact('type'));
    }
}
