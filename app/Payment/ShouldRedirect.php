<?php

namespace App\Payment;

interface ShouldRedirect
{
    public function getRedirectUrl();
}
