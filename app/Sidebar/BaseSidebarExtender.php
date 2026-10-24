<?php

namespace App\Sidebar;

use App\Auth\Authentication;

class BaseSidebarExtender
{
    protected $auth;

    public function __construct(Authentication $auth)
    {
        $this->auth = $auth;
    }
}
