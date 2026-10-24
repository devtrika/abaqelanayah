<?php

use Illuminate\Support\Facades\Route;

Route::View('/about', 'website.about.index');
//Route::View('/partners', 'website.partners.index');

Route::View('/partner-registration', 'website.auth.partner-registration.partner-registration');




