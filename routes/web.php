<?php

use Illuminate\Support\Facades\Route;

Route::get('install/pre-installation', 'InstallController@preInstallation')->name('install.pre_installation');
Route::get('install/configuration', 'InstallController@getConfiguration')->name('install.configuration.show');
Route::post('install/configuration', 'InstallController@postConfiguration')->name('install.configuration.post');
Route::get('install/complete', 'InstallController@complete')->name('install.complete');

Route::get('license', 'LicenseController@create')->name('license.create');
Route::post('license', 'LicenseController@store')->name('license.store');


Route::View('/about', 'public/about/index');
//Route::View('/partners', 'public/partners/index');
Route::View('/bundles-list', 'public/bundles-page/index');
Route::View('/refund-order', 'public/refund-order/refund-order');

Route::View('/verify-account', 'public/auth/verify-account/verify-account');
Route::View('/partner-registration', 'public/auth/partner-registration/partner-registration');




