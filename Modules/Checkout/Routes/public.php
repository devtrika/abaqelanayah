<?php

use Illuminate\Support\Facades\Route;

Route::get('knetsuc', 'CheckoutController@knetsuc');
Route::get('knetfail', 'CheckoutController@knetfail');
Route::any('nbkback', 'CheckoutController@nbkback');
//Route::middleware('auth')->group(function () {
Route::get('checkout', 'CheckoutController@create')->name('checkout.create');
Route::post('checkout', 'CheckoutController@store')->name('checkout.store');

Route::get('checkout/{orderId}/complete', 'CheckoutCompleteController@store')->name('checkout.complete.store');
Route::get('checkout/complete', 'CheckoutCompleteController@show')->name('checkout.complete.show');
//});
Route::get('checkout/{orderId}/payment-canceled', 'PaymentCanceledController@store')->name('checkout.payment_canceled.store');
