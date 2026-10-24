<?php

use Illuminate\Support\Facades\Route;

Route::View('/about', 'website.about.index');
//Route::View('/partners', 'website.partners.index');
Route::View('/bundles-list', 'website.bundles-page.index');
Route::View('/refund-order', 'website.refund-order.refund-order');

Route::View('/verify-account', 'website.auth.verify-account.verify-account');
Route::View('/partner-registration', 'website.auth.partner-registration.partner-registration');




