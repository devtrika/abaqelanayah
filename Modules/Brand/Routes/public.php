<?php

use Illuminate\Support\Facades\Route;

Route::get('brands', 'BrandController@index')->name('brands.index');
Route::get('partners', 'BrandController@partners')->name('brands.partners');
Route::get('partners/{id}', 'BrandController@partnerShow')->name('brands.partner.show');

Route::get('brands/{brand}/products', 'BrandProductController@index')->name('brands.products.index');
