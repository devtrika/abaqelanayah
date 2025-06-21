<?php

use Illuminate\Support\Facades\Route;

Route::get('storefront/featured-categories/{categoryNumber}/products', 'FeaturedCategoryProductController@index')->name('storefront.featured_category_products.index');
Route::get('storefront/tab-products/sections/{sectionNumber}/tabs/{tabNumber}', 'TabProductController@index')->name('storefront.tab_products.index');
Route::get('storefront/product-grid/tabs/{tabNumber}', 'ProductGridController@index')->name('storefront.product_grid.index');
Route::get('storefront/flash-sale-products', 'FlashSaleProductController@index')->name('storefront.flash_sale_products.index');
Route::get('storefront/vertical-products/{columnNumber}', 'VerticalProductController@index')->name('storefront.vertical_products.index');

Route::post('storefront/newsletter-popup', 'NewsletterPopup@store')->name('storefront.newsletter_popup.store');
Route::delete('storefront/newsletter-popup', 'NewsletterPopup@destroy')->name('storefront.newsletter_popup.destroy');

Route::delete('storefront/cookie-bar', 'CookieBarController@destroy')->name('storefront.cookie_bar.destroy');


Route::post('updatepartners', 'FlashSaleProductController@updatepartners')->name('updatepartners');

Route::get('refundorderrequest/{id}', 'FlashSaleProductController@refundorderrequest')->name('refundorderrequest');


Route::get('partner-registration', 'FlashSaleProductController@partnerregistration');
Route::post('addnewpartner', 'FlashSaleProductController@addnewpartner')->name('addnewpartner');

Route::get('submitcreditcode/{id}/{name}', 'FlashSaleProductController@submitcreditcode')->name('submitcreditcode');
Route::get('mybill/{id}', '\Modules\Account\Http\Controllers\AccountOrderController@mybill')->name('mybill');


Route::get('/nbk/{id}', 'FlashSaleProductController@nbk');

Route::post('importbulkproducts', 'FlashSaleProductController@importbulkproducts');
Route::post('updatesbulkproducts', 'FlashSaleProductController@updatesbulkproducts');