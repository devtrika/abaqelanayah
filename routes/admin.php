<?php

use Illuminate\Support\Facades\Route;

// Translation
Route::get('translations', [
    'uses' => 'TranslationController@index',
    'as' => 'admin.translations.index',
    'middleware' => 'can:admin.translations.index',
]);

Route::put('translations/{key}', [
    'uses' => 'TranslationController@update',
    'as' => 'admin.translations.update',
    'middleware' => 'can:admin.translations.edit',
]);

// Translation
Route::get('translations', [
    'uses' => 'TranslationController@index',
    'as' => 'admin.translations.index',
    'middleware' => 'can:admin.translations.index',
]);

Route::put('translations/{key}', [
    'uses' => 'TranslationController@update',
    'as' => 'admin.translations.update',
    'middleware' => 'can:admin.translations.edit',
]);

// Admin
Route::get('/', 'DashboardController@index')->name('admin.dashboard.index');

Route::get('/sales-analytics', [
    'as' => 'admin.sales_analytics.index',
    'uses' => 'SalesAnalyticsController@index',
    'middleware' => 'can:admin.orders.index',
]);

// Admin
Route::get('/', 'DashboardController@index')->name('admin.dashboard.index');

Route::get('/sales-analytics', [
    'as' => 'admin.sales_analytics.index',
    'uses' => 'SalesAnalyticsController@index',
    'middleware' => 'can:admin.orders.index',
]);

// Setting
Route::get('settings', [
    'as' => 'admin.settings.edit',
    'uses' => 'SettingController@edit',
    'middleware' => 'can:admin.settings.edit',
]);

Route::put('settings', [
    'as' => 'admin.settings.update',
    'uses' => 'SettingController@update',
    'middleware' => 'can:admin.settings.edit',
]);

// Setting
Route::get('settings', [
    'as' => 'admin.settings.edit',
    'uses' => 'SettingController@edit',
    'middleware' => 'can:admin.settings.edit',
]);

Route::put('settings', [
    'as' => 'admin.settings.update',
    'uses' => 'SettingController@update',
    'middleware' => 'can:admin.settings.edit',
]);

// Category
Route::get('categories/tree', [
    'as' => 'admin.categories.tree',
    'uses' => 'CategoryTreeController@index',
    'middleware' => 'can:admin.categories.index',
]);

Route::put('categories/tree', [
    'as' => 'admin.categories.tree.update',
    'uses' => 'CategoryTreeController@update',
    'middleware' => 'can:admin.categories.edit',
]);

Route::get('categories', [
    'as' => 'admin.categories.index',
    'uses' => 'CategoryController@index',
    'middleware' => 'can:admin.categories.index',
]);

Route::post('categories', [
    'as' => 'admin.categories.store',
    'uses' => 'CategoryController@store',
    'middleware' => 'can:admin.categories.create',
]);

Route::get('categories/{id}', [
    'as' => 'admin.categories.show',
    'uses' => 'CategoryController@show',
    'middleware' => 'can:admin.categories.edit',
]);

Route::put('categories/{id}', [
    'as' => 'admin.categories.update',
    'uses' => 'CategoryController@update',
    'middleware' => 'can:admin.categories.edit',
]);

Route::delete('categories/{id}', [
    'as' => 'admin.categories.destroy',
    'uses' => 'CategoryController@destroy',
    'middleware' => 'can:admin.categories.destroy',
]);

// Category
Route::get('categories/tree', [
    'as' => 'admin.categories.tree',
    'uses' => 'CategoryTreeController@index',
    'middleware' => 'can:admin.categories.index',
]);

Route::put('categories/tree', [
    'as' => 'admin.categories.tree.update',
    'uses' => 'CategoryTreeController@update',
    'middleware' => 'can:admin.categories.edit',
]);

Route::get('categories', [
    'as' => 'admin.categories.index',
    'uses' => 'CategoryController@index',
    'middleware' => 'can:admin.categories.index',
]);

Route::post('categories', [
    'as' => 'admin.categories.store',
    'uses' => 'CategoryController@store',
    'middleware' => 'can:admin.categories.create',
]);

Route::get('categories/{id}', [
    'as' => 'admin.categories.show',
    'uses' => 'CategoryController@show',
    'middleware' => 'can:admin.categories.edit',
]);

Route::put('categories/{id}', [
    'as' => 'admin.categories.update',
    'uses' => 'CategoryController@update',
    'middleware' => 'can:admin.categories.edit',
]);

Route::delete('categories/{id}', [
    'as' => 'admin.categories.destroy',
    'uses' => 'CategoryController@destroy',
    'middleware' => 'can:admin.categories.destroy',
]);

// Media
Route::get('media', [
    'as' => 'admin.media.index',
    'uses' => 'MediaController@index',
    'middleware' => 'can:admin.media.index',
]);

Route::post('media', [
    'as' => 'admin.media.store',
    'uses' => 'MediaController@store',
    'middleware' => 'can:admin.media.create',
]);

Route::delete('media/{ids?}', [
    'as' => 'admin.media.destroy',
    'uses' => 'MediaController@destroy',
    'middleware' => 'can:admin.media.destroy',
]);

Route::get('file-manager', [
    'uses' => 'FileManagerController@index',
    'as' => 'admin.file_manager.index',
    'middleware' => 'can:admin.media.index',
]);

// Media
Route::get('media', [
    'as' => 'admin.media.index',
    'uses' => 'MediaController@index',
    'middleware' => 'can:admin.media.index',
]);

Route::post('media', [
    'as' => 'admin.media.store',
    'uses' => 'MediaController@store',
    'middleware' => 'can:admin.media.create',
]);

Route::delete('media/{ids?}', [
    'as' => 'admin.media.destroy',
    'uses' => 'MediaController@destroy',
    'middleware' => 'can:admin.media.destroy',
]);

Route::get('file-manager', [
    'uses' => 'FileManagerController@index',
    'as' => 'admin.file_manager.index',
    'middleware' => 'can:admin.media.index',
]);

// Menu
Route::get('menus', [
    'as' => 'admin.menus.index',
    'uses' => 'MenuController@index',
    'middleware' => 'can:admin.menus.index',
]);

Route::get('menus/create', [
    'as' => 'admin.menus.create',
    'uses' => 'MenuController@create',
    'middleware' => 'can:admin.menus.create',
]);

Route::post('menus', [
    'as' => 'admin.menus.store',
    'uses' => 'MenuController@store',
    'middleware' => 'can:admin.menus.create',
]);

Route::get('menus/{id}/edit', [
    'as' => 'admin.menus.edit',
    'uses' => 'MenuController@edit',
    'middleware' => 'can:admin.menus.edit',
]);

Route::put('menus/{id}', [
    'as' => 'admin.menus.update',
    'uses' => 'MenuController@update',
    'middleware' => 'can:admin.menus.edit',
]);

Route::delete('menus/{ids?}', [
    'as' => 'admin.menus.destroy',
    'uses' => 'MenuController@destroy',
    'middleware' => 'can:admin.menus.destroy',
]);

Route::get('menus/{menuId?}/items/create', [
    'as' => 'admin.menus.items.create',
    'uses' => 'MenuItemController@create',
    'middleware' => 'can:admin.menu_items.create',
]);

Route::post('menus/{menuId}/items', [
    'as' => 'admin.menus.items.store',
    'uses' => 'MenuItemController@store',
    'middleware' => 'can:admin.menu_items.create',
]);

Route::get('menus/{menuId}/items/{id}/edit', [
    'as' => 'admin.menus.items.edit',
    'uses' => 'MenuItemController@edit',
    'middleware' => 'can:admin.menu_items.edit',
]);

Route::put('menus/{menuId}/items/{id}', [
    'as' => 'admin.menus.items.update',
    'uses' => 'MenuItemController@update',
    'middleware' => 'can:admin.menu_items.edit',
]);

Route::delete('menus/items/{id}', [
    'as' => 'admin.menus.items.destroy',
    'uses' => 'MenuItemController@destroy',
    'middleware' => 'can:admin.menu_items.destroy',
]);

Route::put('menus/items/order', [
    'as' => 'admin.menus.items.order.update',
    'uses' => 'MenuItemOrderController@update',
    'middleware' => 'can:admin.menu_items.edit',
]);

// Menu
Route::get('menus', [
    'as' => 'admin.menus.index',
    'uses' => 'MenuController@index',
    'middleware' => 'can:admin.menus.index',
]);

Route::get('menus/create', [
    'as' => 'admin.menus.create',
    'uses' => 'MenuController@create',
    'middleware' => 'can:admin.menus.create',
]);

Route::post('menus', [
    'as' => 'admin.menus.store',
    'uses' => 'MenuController@store',
    'middleware' => 'can:admin.menus.create',
]);

Route::get('menus/{id}/edit', [
    'as' => 'admin.menus.edit',
    'uses' => 'MenuController@edit',
    'middleware' => 'can:admin.menus.edit',
]);

Route::put('menus/{id}', [
    'as' => 'admin.menus.update',
    'uses' => 'MenuController@update',
    'middleware' => 'can:admin.menus.edit',
]);

Route::delete('menus/{ids?}', [
    'as' => 'admin.menus.destroy',
    'uses' => 'MenuController@destroy',
    'middleware' => 'can:admin.menus.destroy',
]);

Route::get('menus/{menuId?}/items/create', [
    'as' => 'admin.menus.items.create',
    'uses' => 'MenuItemController@create',
    'middleware' => 'can:admin.menu_items.create',
]);

Route::post('menus/{menuId}/items', [
    'as' => 'admin.menus.items.store',
    'uses' => 'MenuItemController@store',
    'middleware' => 'can:admin.menu_items.create',
]);

Route::get('menus/{menuId}/items/{id}/edit', [
    'as' => 'admin.menus.items.edit',
    'uses' => 'MenuItemController@edit',
    'middleware' => 'can:admin.menu_items.edit',
]);

Route::put('menus/{menuId}/items/{id}', [
    'as' => 'admin.menus.items.update',
    'uses' => 'MenuItemController@update',
    'middleware' => 'can:admin.menu_items.edit',
]);

Route::delete('menus/items/{id}', [
    'as' => 'admin.menus.items.destroy',
    'uses' => 'MenuItemController@destroy',
    'middleware' => 'can:admin.menu_items.destroy',
]);

Route::put('menus/items/order', [
    'as' => 'admin.menus.items.order.update',
    'uses' => 'MenuItemOrderController@update',
    'middleware' => 'can:admin.menu_items.edit',
]);

// Attribute
Route::get('attributes', [
    'as' => 'admin.attributes.index',
    'uses' => 'AttributeController@index',
    'middleware' => 'can:admin.attributes.index',
]);

Route::get('attributes/create', [
    'as' => 'admin.attributes.create',
    'uses' => 'AttributeController@create',
    'middleware' => 'can:admin.attributes.create',
]);

Route::post('attributes', [
    'as' => 'admin.attributes.store',
    'uses' => 'AttributeController@store',
    'middleware' => 'can:admin.attributes.create',
]);

Route::get('attributes/{id}/edit', [
    'as' => 'admin.attributes.edit',
    'uses' => 'AttributeController@edit',
    'middleware' => 'can:admin.attributes.edit',
]);

Route::put('attributes/{id}', [
    'as' => 'admin.attributes.update',
    'uses' => 'AttributeController@update',
    'middleware' => 'can:admin.attributes.edit',
]);

Route::delete('attributes/{ids?}', [
    'as' => 'admin.attributes.destroy',
    'uses' => 'AttributeController@destroy',
    'middleware' => 'can:admin.attributes.destroy',
]);

Route::get('attributes-sets', [
    'as' => 'admin.attribute_sets.index',
    'uses' => 'AttributeSetController@index',
    'middleware' => 'can:admin.attribute_sets.index',
]);

Route::get('attributes-sets/create', [
    'as' => 'admin.attribute_sets.create',
    'uses' => 'AttributeSetController@create',
    'middleware' => 'can:admin.attribute_sets.create',
]);

Route::post('attributes-sets', [
    'as' => 'admin.attribute_sets.store',
    'uses' => 'AttributeSetController@store',
    'middleware' => 'can:admin.attribute_sets.create',
]);

Route::get('attributes-sets/{id}/edit', [
    'as' => 'admin.attribute_sets.edit',
    'uses' => 'AttributeSetController@edit',
    'middleware' => 'can:admin.attribute_sets.edit',
]);

Route::put('attributes-sets/{id}', [
    'as' => 'admin.attribute_sets.update',
    'uses' => 'AttributeSetController@update',
    'middleware' => 'can:admin.attribute_sets.edit',
]);

Route::delete('attributes-sets/{ids?}', [
    'as' => 'admin.attribute_sets.destroy',
    'uses' => 'AttributeSetController@destroy',
    'middleware' => 'can:admin.attribute_sets.destroy',
]);

// Attribute
Route::get('attributes', [
    'as' => 'admin.attributes.index',
    'uses' => 'AttributeController@index',
    'middleware' => 'can:admin.attributes.index',
]);

Route::get('attributes/create', [
    'as' => 'admin.attributes.create',
    'uses' => 'AttributeController@create',
    'middleware' => 'can:admin.attributes.create',
]);

Route::post('attributes', [
    'as' => 'admin.attributes.store',
    'uses' => 'AttributeController@store',
    'middleware' => 'can:admin.attributes.create',
]);

Route::get('attributes/{id}/edit', [
    'as' => 'admin.attributes.edit',
    'uses' => 'AttributeController@edit',
    'middleware' => 'can:admin.attributes.edit',
]);

Route::put('attributes/{id}', [
    'as' => 'admin.attributes.update',
    'uses' => 'AttributeController@update',
    'middleware' => 'can:admin.attributes.edit',
]);

Route::delete('attributes/{ids?}', [
    'as' => 'admin.attributes.destroy',
    'uses' => 'AttributeController@destroy',
    'middleware' => 'can:admin.attributes.destroy',
]);

Route::get('attributes-sets', [
    'as' => 'admin.attribute_sets.index',
    'uses' => 'AttributeSetController@index',
    'middleware' => 'can:admin.attribute_sets.index',
]);

Route::get('attributes-sets/create', [
    'as' => 'admin.attribute_sets.create',
    'uses' => 'AttributeSetController@create',
    'middleware' => 'can:admin.attribute_sets.create',
]);

Route::post('attributes-sets', [
    'as' => 'admin.attribute_sets.store',
    'uses' => 'AttributeSetController@store',
    'middleware' => 'can:admin.attribute_sets.create',
]);

Route::get('attributes-sets/{id}/edit', [
    'as' => 'admin.attribute_sets.edit',
    'uses' => 'AttributeSetController@edit',
    'middleware' => 'can:admin.attribute_sets.edit',
]);

Route::put('attributes-sets/{id}', [
    'as' => 'admin.attribute_sets.update',
    'uses' => 'AttributeSetController@update',
    'middleware' => 'can:admin.attribute_sets.edit',
]);

Route::delete('attributes-sets/{ids?}', [
    'as' => 'admin.attribute_sets.destroy',
    'uses' => 'AttributeSetController@destroy',
    'middleware' => 'can:admin.attribute_sets.destroy',
]);

// Brand
Route::get('brands', [
    'as' => 'admin.brands.index',
    'uses' => 'BrandController@index',
    'middleware' => 'can:admin.brands.index',
]);

Route::get('brands/create', [
    'as' => 'admin.brands.create',
    'uses' => 'BrandController@create',
    'middleware' => 'can:admin.brands.create',
]);

Route::post('brands', [
    'as' => 'admin.brands.store',
    'uses' => 'BrandController@store',
    'middleware' => 'can:admin.brands.create',
]);

Route::get('brands/{id}/edit', [
    'as' => 'admin.brands.edit',
    'uses' => 'BrandController@edit',
    'middleware' => 'can:admin.brands.edit',
]);

Route::put('brands/{id}', [
    'as' => 'admin.brands.update',
    'uses' => 'BrandController@update',
    'middleware' => 'can:admin.brands.edit',
]);

Route::delete('brands/{ids?}', [
    'as' => 'admin.brands.destroy',
    'uses' => 'BrandController@destroy',
    'middleware' => 'can:admin.brands.destroy',
]);

// append

Route::get('brandusers/accept/{id}', 'BrandController@accept');
Route::get('brandusers/notaccept/{id}', 'BrandController@notaccept');
Route::get('brandusers/deletes/{id}', 'BrandController@deletes');

// Brand
Route::get('brands', [
    'as' => 'admin.brands.index',
    'uses' => 'BrandController@index',
    'middleware' => 'can:admin.brands.index',
]);

Route::get('brands/create', [
    'as' => 'admin.brands.create',
    'uses' => 'BrandController@create',
    'middleware' => 'can:admin.brands.create',
]);

Route::post('brands', [
    'as' => 'admin.brands.store',
    'uses' => 'BrandController@store',
    'middleware' => 'can:admin.brands.create',
]);

Route::get('brands/{id}/edit', [
    'as' => 'admin.brands.edit',
    'uses' => 'BrandController@edit',
    'middleware' => 'can:admin.brands.edit',
]);

Route::put('brands/{id}', [
    'as' => 'admin.brands.update',
    'uses' => 'BrandController@update',
    'middleware' => 'can:admin.brands.edit',
]);

Route::delete('brands/{ids?}', [
    'as' => 'admin.brands.destroy',
    'uses' => 'BrandController@destroy',
    'middleware' => 'can:admin.brands.destroy',
]);

// append

Route::get('brandusers/accept/{id}', 'BrandController@accept');
Route::get('brandusers/notaccept/{id}', 'BrandController@notaccept');
Route::get('brandusers/deletes/{id}', 'BrandController@deletes');

// Coupon
Route::get('coupons', [
    'as' => 'admin.coupons.index',
    'uses' => 'CouponController@index',
    'middleware' => 'can:admin.coupons.index',
]);

Route::get('coupons/create', [
    'as' => 'admin.coupons.create',
    'uses' => 'CouponController@create',
    'middleware' => 'can:admin.coupons.create',
]);

Route::post('coupons', [
    'as' => 'admin.coupons.store',
    'uses' => 'CouponController@store',
    'middleware' => 'can:admin.coupons.create',
]);

Route::get('coupons/{id}/edit', [
    'as' => 'admin.coupons.edit',
    'uses' => 'CouponController@edit',
    'middleware' => 'can:admin.coupons.edit',
]);

Route::put('coupons/{id}', [
    'as' => 'admin.coupons.update',
    'uses' => 'CouponController@update',
    'middleware' => 'can:admin.coupons.edit',
]);

Route::delete('coupons/{ids?}', [
    'as' => 'admin.coupons.destroy',
    'uses' => 'CouponController@destroy',
    'middleware' => 'can:admin.coupons.destroy',
]);

// Coupon
Route::get('coupons', [
    'as' => 'admin.coupons.index',
    'uses' => 'CouponController@index',
    'middleware' => 'can:admin.coupons.index',
]);

Route::get('coupons/create', [
    'as' => 'admin.coupons.create',
    'uses' => 'CouponController@create',
    'middleware' => 'can:admin.coupons.create',
]);

Route::post('coupons', [
    'as' => 'admin.coupons.store',
    'uses' => 'CouponController@store',
    'middleware' => 'can:admin.coupons.create',
]);

Route::get('coupons/{id}/edit', [
    'as' => 'admin.coupons.edit',
    'uses' => 'CouponController@edit',
    'middleware' => 'can:admin.coupons.edit',
]);

Route::put('coupons/{id}', [
    'as' => 'admin.coupons.update',
    'uses' => 'CouponController@update',
    'middleware' => 'can:admin.coupons.edit',
]);

Route::delete('coupons/{ids?}', [
    'as' => 'admin.coupons.destroy',
    'uses' => 'CouponController@destroy',
    'middleware' => 'can:admin.coupons.destroy',
]);

// Currency
Route::get('currency-rates', [
    'as' => 'admin.currency_rates.index',
    'uses' => 'CurrencyRateController@index',
    'middleware' => 'can:admin.currency_rates.index',
]);

Route::get('currency-rates/{id}/edit', [
    'as' => 'admin.currency_rates.edit',
    'uses' => 'CurrencyRateController@edit',
    'middleware' => 'can:admin.currency_rates.edit',
]);

Route::put('currency-rates/{id}', [
    'as' => 'admin.currency_rates.update',
    'uses' => 'CurrencyRateController@update',
    'middleware' => 'can:admin.currency_rates.edit',
]);

Route::get('currency-rates/refresh', [
    'as' => 'admin.currency_rates.refresh',
    'uses' => 'CurrencyRateController@refresh',
    'middleware' => 'can:admin.currency_rates.edit',
]);

// Currency
Route::get('currency-rates', [
    'as' => 'admin.currency_rates.index',
    'uses' => 'CurrencyRateController@index',
    'middleware' => 'can:admin.currency_rates.index',
]);

Route::get('currency-rates/{id}/edit', [
    'as' => 'admin.currency_rates.edit',
    'uses' => 'CurrencyRateController@edit',
    'middleware' => 'can:admin.currency_rates.edit',
]);

Route::put('currency-rates/{id}', [
    'as' => 'admin.currency_rates.update',
    'uses' => 'CurrencyRateController@update',
    'middleware' => 'can:admin.currency_rates.edit',
]);

Route::get('currency-rates/refresh', [
    'as' => 'admin.currency_rates.refresh',
    'uses' => 'CurrencyRateController@refresh',
    'middleware' => 'can:admin.currency_rates.edit',
]);

// FlashSale
Route::get('flash-sales', [
    'as' => 'admin.flash_sales.index',
    'uses' => 'FlashSaleController@index',
    'middleware' => 'can:admin.flash_sales.index',
]);

Route::get('flash-sales/create', [
    'as' => 'admin.flash_sales.create',
    'uses' => 'FlashSaleController@create',
    'middleware' => 'can:admin.flash_sales.create',
]);

Route::post('flash-sales', [
    'as' => 'admin.flash_sales.store',
    'uses' => 'FlashSaleController@store',
    'middleware' => 'can:admin.flash_sales.create',
]);

Route::get('flash-sales/{id}/edit', [
    'as' => 'admin.flash_sales.edit',
    'uses' => 'FlashSaleController@edit',
    'middleware' => 'can:admin.flash_sales.edit',
]);

Route::put('flash-sales/{id}', [
    'as' => 'admin.flash_sales.update',
    'uses' => 'FlashSaleController@update',
    'middleware' => 'can:admin.flash_sales.edit',
]);

Route::delete('flash-sales/{ids?}', [
    'as' => 'admin.flash_sales.destroy',
    'uses' => 'FlashSaleController@destroy',
    'middleware' => 'can:admin.flash_sales.destroy',
]);

// FlashSale
Route::get('flash-sales', [
    'as' => 'admin.flash_sales.index',
    'uses' => 'FlashSaleController@index',
    'middleware' => 'can:admin.flash_sales.index',
]);

Route::get('flash-sales/create', [
    'as' => 'admin.flash_sales.create',
    'uses' => 'FlashSaleController@create',
    'middleware' => 'can:admin.flash_sales.create',
]);

Route::post('flash-sales', [
    'as' => 'admin.flash_sales.store',
    'uses' => 'FlashSaleController@store',
    'middleware' => 'can:admin.flash_sales.create',
]);

Route::get('flash-sales/{id}/edit', [
    'as' => 'admin.flash_sales.edit',
    'uses' => 'FlashSaleController@edit',
    'middleware' => 'can:admin.flash_sales.edit',
]);

Route::put('flash-sales/{id}', [
    'as' => 'admin.flash_sales.update',
    'uses' => 'FlashSaleController@update',
    'middleware' => 'can:admin.flash_sales.edit',
]);

Route::delete('flash-sales/{ids?}', [
    'as' => 'admin.flash_sales.destroy',
    'uses' => 'FlashSaleController@destroy',
    'middleware' => 'can:admin.flash_sales.destroy',
]);

// Option
Route::get('options', [
    'as' => 'admin.options.index',
    'uses' => 'OptionController@index',
    'middleware' => 'can:admin.options.index',
]);

Route::get('options/create', [
    'as' => 'admin.options.create',
    'uses' => 'OptionController@create',
    'middleware' => 'can:admin.options.create',
]);

Route::post('options', [
    'as' => 'admin.options.store',
    'uses' => 'OptionController@store',
    'middleware' => 'can:admin.options.create',
]);

Route::get('options/{id}', [
    'as' => 'admin.options.show',
    'uses' => 'OptionController@show',
    'middleware' => 'can:admin.options.edit',
]);

Route::get('options/{id}/edit', [
    'as' => 'admin.options.edit',
    'uses' => 'OptionController@edit',
    'middleware' => 'can:admin.options.edit',
]);

Route::put('options/{id}', [
    'as' => 'admin.options.update',
    'uses' => 'OptionController@update',
    'middleware' => 'can:admin.options.edit',
]);

Route::delete('options/{ids}', [
    'as' => 'admin.options.destroy',
    'uses' => 'OptionController@destroy',
    'middleware' => 'can:admin.options.destroy',
]);

// Option
Route::get('options', [
    'as' => 'admin.options.index',
    'uses' => 'OptionController@index',
    'middleware' => 'can:admin.options.index',
]);

Route::get('options/create', [
    'as' => 'admin.options.create',
    'uses' => 'OptionController@create',
    'middleware' => 'can:admin.options.create',
]);

Route::post('options', [
    'as' => 'admin.options.store',
    'uses' => 'OptionController@store',
    'middleware' => 'can:admin.options.create',
]);

Route::get('options/{id}', [
    'as' => 'admin.options.show',
    'uses' => 'OptionController@show',
    'middleware' => 'can:admin.options.edit',
]);

Route::get('options/{id}/edit', [
    'as' => 'admin.options.edit',
    'uses' => 'OptionController@edit',
    'middleware' => 'can:admin.options.edit',
]);

Route::put('options/{id}', [
    'as' => 'admin.options.update',
    'uses' => 'OptionController@update',
    'middleware' => 'can:admin.options.edit',
]);

Route::delete('options/{ids}', [
    'as' => 'admin.options.destroy',
    'uses' => 'OptionController@destroy',
    'middleware' => 'can:admin.options.destroy',
]);

// Order
Route::get('orders', [
    'as' => 'admin.orders.index',
    'uses' => 'OrderController@index',
    'middleware' => 'can:admin.orders.index',
]);

Route::get('orders/{id}', [
    'as' => 'admin.orders.show',
    'uses' => 'OrderController@show',
    'middleware' => 'can:admin.orders.show',
]);

Route::put('orders/{order}/status', [
    'as' => 'admin.orders.status.update',
    'uses' => 'OrderStatusController@update',
    'middleware' => 'can:admin.orders.edit',
]);

Route::post('orders/{order}/email', [
    'as' => 'admin.orders.email.store',
    'uses' => 'OrderEmailController@store',
    'middleware' => 'can:admin.orders.show',
]);

Route::get('orders/{order}/print', [
    'as' => 'admin.orders.print.show',
    'uses' => 'OrderPrintController@show',
    'middleware' => 'can:admin.orders.show',
]);

// Order
Route::get('orders', [
    'as' => 'admin.orders.index',
    'uses' => 'OrderController@index',
    'middleware' => 'can:admin.orders.index',
]);

Route::get('orders/{id}', [
    'as' => 'admin.orders.show',
    'uses' => 'OrderController@show',
    'middleware' => 'can:admin.orders.show',
]);

Route::put('orders/{order}/status', [
    'as' => 'admin.orders.status.update',
    'uses' => 'OrderStatusController@update',
    'middleware' => 'can:admin.orders.edit',
]);

Route::post('orders/{order}/email', [
    'as' => 'admin.orders.email.store',
    'uses' => 'OrderEmailController@store',
    'middleware' => 'can:admin.orders.show',
]);

Route::get('orders/{order}/print', [
    'as' => 'admin.orders.print.show',
    'uses' => 'OrderPrintController@show',
    'middleware' => 'can:admin.orders.show',
]);

// Product
Route::get('products', [
    'as' => 'admin.products.index',
    'uses' => 'ProductController@index',
    'middleware' => 'can:admin.products.index',
]);

Route::get('products/create', [
    'as' => 'admin.products.create',
    'uses' => 'ProductController@create',
    'middleware' => 'can:admin.products.create',
]);

Route::post('products', [
    'as' => 'admin.products.store',
    'uses' => 'ProductController@store',
    'middleware' => 'can:admin.products.create',
]);

Route::get('products/{id}/edit', [
    'as' => 'admin.products.edit',
    'uses' => 'ProductController@edit',
    'middleware' => 'can:admin.products.edit',
]);

Route::put('products/{id}', [
    'as' => 'admin.products.update',
    'uses' => 'ProductController@update',
    'middleware' => 'can:admin.products.edit',
]);

Route::delete('products/{ids}', [
    'as' => 'admin.products.destroy',
    'uses' => 'ProductController@destroy',
    'middleware' => 'can:admin.products.destroy',
]);

// Product
Route::get('products', [
    'as' => 'admin.products.index',
    'uses' => 'ProductController@index',
    'middleware' => 'can:admin.products.index',
]);

Route::get('products/create', [
    'as' => 'admin.products.create',
    'uses' => 'ProductController@create',
    'middleware' => 'can:admin.products.create',
]);

Route::post('products', [
    'as' => 'admin.products.store',
    'uses' => 'ProductController@store',
    'middleware' => 'can:admin.products.create',
]);

Route::get('products/{id}/edit', [
    'as' => 'admin.products.edit',
    'uses' => 'ProductController@edit',
    'middleware' => 'can:admin.products.edit',
]);

Route::put('products/{id}', [
    'as' => 'admin.products.update',
    'uses' => 'ProductController@update',
    'middleware' => 'can:admin.products.edit',
]);

Route::delete('products/{ids}', [
    'as' => 'admin.products.destroy',
    'uses' => 'ProductController@destroy',
    'middleware' => 'can:admin.products.destroy',
]);

// Report
Route::get('reports', [
    'as' => 'admin.reports.index',
    'uses' => 'ReportController@index',
    'middleware' => 'can:admin.reports.index',
]);

// Report
Route::get('reports', [
    'as' => 'admin.reports.index',
    'uses' => 'ReportController@index',
    'middleware' => 'can:admin.reports.index',
]);

// Review
Route::get('reviews', [
    'as' => 'admin.reviews.index',
    'uses' => 'ReviewController@index',
    'middleware' => 'can:admin.reviews.index',
]);

Route::get('reviews/{id}/edit', [
    'as' => 'admin.reviews.edit',
    'uses' => 'ReviewController@edit',
    'middleware' => 'can:admin.reviews.edit',
]);

Route::put('reviews/{id}', [
    'as' => 'admin.reviews.update',
    'uses' => 'ReviewController@update',
    'middleware' => 'can:admin.reviews.edit',
]);

Route::delete('reviews/{ids?}', [
    'as' => 'admin.reviews.destroy',
    'uses' => 'ReviewController@destroy',
    'middleware' => 'can:admin.reviews.destroy',
]);

// Review
Route::get('reviews', [
    'as' => 'admin.reviews.index',
    'uses' => 'ReviewController@index',
    'middleware' => 'can:admin.reviews.index',
]);

Route::get('reviews/{id}/edit', [
    'as' => 'admin.reviews.edit',
    'uses' => 'ReviewController@edit',
    'middleware' => 'can:admin.reviews.edit',
]);

Route::put('reviews/{id}', [
    'as' => 'admin.reviews.update',
    'uses' => 'ReviewController@update',
    'middleware' => 'can:admin.reviews.edit',
]);

Route::delete('reviews/{ids?}', [
    'as' => 'admin.reviews.destroy',
    'uses' => 'ReviewController@destroy',
    'middleware' => 'can:admin.reviews.destroy',
]);

// Slider
Route::get('sliders', [
    'as' => 'admin.sliders.index',
    'uses' => 'SliderController@index',
    'middleware' => 'can:admin.sliders.index',
]);

Route::get('sliders/create', [
    'as' => 'admin.sliders.create',
    'uses' => 'SliderController@create',
    'middleware' => 'can:admin.sliders.create',
]);

Route::post('sliders', [
    'as' => 'admin.sliders.store',
    'uses' => 'SliderController@store',
    'middleware' => 'can:admin.sliders.create',
]);

Route::get('sliders/{id}/edit', [
    'as' => 'admin.sliders.edit',
    'uses' => 'SliderController@edit',
    'middleware' => 'can:admin.sliders.edit',
]);

Route::put('sliders/{id}', [
    'as' => 'admin.sliders.update',
    'uses' => 'SliderController@update',
    'middleware' => 'can:admin.sliders.edit',
]);

Route::delete('sliders/{ids?}', [
    'as' => 'admin.sliders.destroy',
    'uses' => 'SliderController@destroy',
    'middleware' => 'can:admin.sliders.destroy',
]);

Route::get('slider-options', [
    'as' => 'admin.slider_options.index',
    'uses' => 'SliderOptionController@index',
    'middleware' => 'can:admin.slider_options.index',
]);

Route::get('slider-options/create', [
    'as' => 'admin.slider_options.create',
    'uses' => 'SliderOptionController@create',
    'middleware' => 'can:admin.slider_options.create',
]);

Route::post('slider-options', [
    'as' => 'admin.slider_options.store',
    'uses' => 'SliderOptionController@store',
    'middleware' => 'can:admin.slider_options.create',
]);

Route::get('slider-options/{id}/edit', [
    'as' => 'admin.slider_options.edit',
    'uses' => 'SliderOptionController@edit',
    'middleware' => 'can:admin.slider_options.edit',
]);

Route::put('slider-options/{id}', [
    'as' => 'admin.slider_options.update',
    'uses' => 'SliderOptionController@update',
    'middleware' => 'can:admin.slider_options.edit',
]);

Route::delete('slider-options/{ids?}', [
    'as' => 'admin.slider_options.destroy',
    'uses' => 'SliderOptionController@destroy',
    'middleware' => 'can:admin.slider_options.destroy',
]);

// Slider
Route::get('sliders', [
    'as' => 'admin.sliders.index',
    'uses' => 'SliderController@index',
    'middleware' => 'can:admin.sliders.index',
]);

Route::get('sliders/create', [
    'as' => 'admin.sliders.create',
    'uses' => 'SliderController@create',
    'middleware' => 'can:admin.sliders.create',
]);

Route::post('sliders', [
    'as' => 'admin.sliders.store',
    'uses' => 'SliderController@store',
    'middleware' => 'can:admin.sliders.create',
]);

Route::get('sliders/{id}/edit', [
    'as' => 'admin.sliders.edit',
    'uses' => 'SliderController@edit',
    'middleware' => 'can:admin.sliders.edit',
]);

Route::put('sliders/{id}', [
    'as' => 'admin.sliders.update',
    'uses' => 'SliderController@update',
    'middleware' => 'can:admin.sliders.edit',
]);

Route::delete('sliders/{ids?}', [
    'as' => 'admin.sliders.destroy',
    'uses' => 'SliderController@destroy',
    'middleware' => 'can:admin.sliders.destroy',
]);

Route::get('slider-options', [
    'as' => 'admin.slider_options.index',
    'uses' => 'SliderOptionController@index',
    'middleware' => 'can:admin.slider_options.index',
]);

Route::get('slider-options/create', [
    'as' => 'admin.slider_options.create',
    'uses' => 'SliderOptionController@create',
    'middleware' => 'can:admin.slider_options.create',
]);

Route::post('slider-options', [
    'as' => 'admin.slider_options.store',
    'uses' => 'SliderOptionController@store',
    'middleware' => 'can:admin.slider_options.create',
]);

Route::get('slider-options/{id}/edit', [
    'as' => 'admin.slider_options.edit',
    'uses' => 'SliderOptionController@edit',
    'middleware' => 'can:admin.slider_options.edit',
]);

Route::put('slider-options/{id}', [
    'as' => 'admin.slider_options.update',
    'uses' => 'SliderOptionController@update',
    'middleware' => 'can:admin.slider_options.edit',
]);

Route::delete('slider-options/{ids?}', [
    'as' => 'admin.slider_options.destroy',
    'uses' => 'SliderOptionController@destroy',
    'middleware' => 'can:admin.slider_options.destroy',
]);

// Tag
Route::get('tags', [
    'as' => 'admin.tags.index',
    'uses' => 'TagController@index',
    'middleware' => 'can:admin.tags.index',
]);

Route::get('tags/create', [
    'as' => 'admin.tags.create',
    'uses' => 'TagController@create',
    'middleware' => 'can:admin.tags.create',
]);

Route::post('tags', [
    'as' => 'admin.tags.store',
    'uses' => 'TagController@store',
    'middleware' => 'can:admin.tags.create',
]);

Route::get('tags/{id}/edit', [
    'as' => 'admin.tags.edit',
    'uses' => 'TagController@edit',
    'middleware' => 'can:admin.tags.edit',
]);

Route::put('tags/{id}', [
    'as' => 'admin.tags.update',
    'uses' => 'TagController@update',
    'middleware' => 'can:admin.tags.edit',
]);

Route::delete('tags/{ids?}', [
    'as' => 'admin.tags.destroy',
    'uses' => 'TagController@destroy',
    'middleware' => 'can:admin.tags.destroy',
]);

// append

// Tag
Route::get('tags', [
    'as' => 'admin.tags.index',
    'uses' => 'TagController@index',
    'middleware' => 'can:admin.tags.index',
]);

Route::get('tags/create', [
    'as' => 'admin.tags.create',
    'uses' => 'TagController@create',
    'middleware' => 'can:admin.tags.create',
]);

Route::post('tags', [
    'as' => 'admin.tags.store',
    'uses' => 'TagController@store',
    'middleware' => 'can:admin.tags.create',
]);

Route::get('tags/{id}/edit', [
    'as' => 'admin.tags.edit',
    'uses' => 'TagController@edit',
    'middleware' => 'can:admin.tags.edit',
]);

Route::put('tags/{id}', [
    'as' => 'admin.tags.update',
    'uses' => 'TagController@update',
    'middleware' => 'can:admin.tags.edit',
]);

Route::delete('tags/{ids?}', [
    'as' => 'admin.tags.destroy',
    'uses' => 'TagController@destroy',
    'middleware' => 'can:admin.tags.destroy',
]);

// append

// Tax
Route::get('taxes', [
    'as' => 'admin.taxes.index',
    'uses' => 'TaxController@index',
    'middleware' => 'can:admin.taxes.index',
]);

Route::get('taxes/create', [
    'as' => 'admin.taxes.create',
    'uses' => 'TaxController@create',
    'middleware' => 'can:admin.taxes.create',
]);

Route::post('taxes', [
    'as' => 'admin.taxes.store',
    'uses' => 'TaxController@store',
    'middleware' => 'can:admin.taxes.create',
]);

Route::get('taxes/{id}/edit', [
    'as' => 'admin.taxes.edit',
    'uses' => 'TaxController@edit',
    'middleware' => 'can:admin.taxes.edit',
]);

Route::put('taxes/{id}', [
    'as' => 'admin.taxes.update',
    'uses' => 'TaxController@update',
    'middleware' => 'can:admin.taxes.edit',
]);

Route::delete('taxes/{ids?}', [
    'as' => 'admin.taxes.destroy',
    'uses' => 'TaxController@destroy',
    'middleware' => 'can:admin.taxes.destroy',
]);

// Tax
Route::get('taxes', [
    'as' => 'admin.taxes.index',
    'uses' => 'TaxController@index',
    'middleware' => 'can:admin.taxes.index',
]);

Route::get('taxes/create', [
    'as' => 'admin.taxes.create',
    'uses' => 'TaxController@create',
    'middleware' => 'can:admin.taxes.create',
]);

Route::post('taxes', [
    'as' => 'admin.taxes.store',
    'uses' => 'TaxController@store',
    'middleware' => 'can:admin.taxes.create',
]);

Route::get('taxes/{id}/edit', [
    'as' => 'admin.taxes.edit',
    'uses' => 'TaxController@edit',
    'middleware' => 'can:admin.taxes.edit',
]);

Route::put('taxes/{id}', [
    'as' => 'admin.taxes.update',
    'uses' => 'TaxController@update',
    'middleware' => 'can:admin.taxes.edit',
]);

Route::delete('taxes/{ids?}', [
    'as' => 'admin.taxes.destroy',
    'uses' => 'TaxController@destroy',
    'middleware' => 'can:admin.taxes.destroy',
]);

// Transaction
Route::get('transactions', [
    'as' => 'admin.transactions.index',
    'uses' => 'TransactionController@index',
    'middleware' => 'can:admin.transactions.index',
]);

// Transaction
Route::get('transactions', [
    'as' => 'admin.transactions.index',
    'uses' => 'TransactionController@index',
    'middleware' => 'can:admin.transactions.index',
]);

// User
Route::get('login', 'AuthController@getLogin')->name('admin.login');
Route::post('login', 'AuthController@postLogin')->name('admin.login.post');

Route::get('logout', 'AuthController@getLogout')->name('admin.logout');

Route::get('password/reset', 'AuthController@getReset')->name('admin.reset');
Route::post('password/reset', 'AuthController@postReset')->name('admin.reset.post');
Route::get('password/reset/{email}/{code}', 'AuthController@getResetComplete')->name('admin.reset.complete');
Route::post('password/reset/{email}/{code}', 'AuthController@postResetComplete')->name('admin.reset.complete.post');

Route::get('users', [
    'as' => 'admin.users.index',
    'uses' => 'UserController@index',
    'middleware' => 'can:admin.users.index',
]);

Route::get('users/create', [
    'as' => 'admin.users.create',
    'uses' => 'UserController@create',
    'middleware' => 'can:admin.users.create',
]);

Route::post('users', [
    'as' => 'admin.users.store',
    'uses' => 'UserController@store',
    'middleware' => 'can:admin.users.create',
]);

Route::get('users/{id}/edit', [
    'as' => 'admin.users.edit',
    'uses' => 'UserController@edit',
    'middleware' => 'can:admin.users.edit',
]);

Route::put('users/{id}/edit', [
    'as' => 'admin.users.update',
    'uses' => 'UserController@update',
    'middleware' => 'can:admin.users.edit',
]);

Route::delete('users/{ids?}', [
    'as' => 'admin.users.destroy',
    'uses' => 'UserController@destroy',
    'middleware' => 'can:admin.users.destroy',
]);

Route::get('users/{id}/reset-password', [
    'as' => 'admin.users.reset_password',
    'uses' => 'UserResetPasswordController@store',
    'middleware' => 'can:admin.users.edit',
]);

Route::get('roles', [
    'as' => 'admin.roles.index',
    'uses' => 'RoleController@index',
    'middleware' => 'can:admin.roles.index',
]);

Route::get('roles/create', [
    'as' => 'admin.roles.create',
    'uses' => 'RoleController@create',
    'middleware' => 'can:admin.roles.create',
]);

Route::post('roles', [
    'as' => 'admin.roles.store',
    'uses' => 'RoleController@store',
    'middleware' => 'can:admin.roles.create',
]);

Route::get('roles/{id}/edit', [
    'as' => 'admin.roles.edit',
    'uses' => 'RoleController@edit',
    'middleware' => 'can:admin.roles.edit',
]);

Route::put('roles/{id}/edit', [
    'as' => 'admin.roles.update',
    'uses' => 'RoleController@update',
    'middleware' => 'can:admin.roles.edit',
]);

Route::delete('roles/{ids?}', [
    'as' => 'admin.roles.destroy',
    'uses' => 'RoleController@destroy',
    'middleware' => 'can:admin.roles.destroy',
]);

// Profile
Route::get('profile', [
    'as' => 'admin.profile.edit',
    'uses' => 'ProfileController@edit',
]);

Route::put('profile', [
    'as' => 'admin.profile.update',
    'uses' => 'ProfileController@update',
]);

// User
Route::get('login', 'AuthController@getLogin')->name('admin.login');
Route::post('login', 'AuthController@postLogin')->name('admin.login.post');

Route::get('logout', 'AuthController@getLogout')->name('admin.logout');

Route::get('password/reset', 'AuthController@getReset')->name('admin.reset');
Route::post('password/reset', 'AuthController@postReset')->name('admin.reset.post');
Route::get('password/reset/{email}/{code}', 'AuthController@getResetComplete')->name('admin.reset.complete');
Route::post('password/reset/{email}/{code}', 'AuthController@postResetComplete')->name('admin.reset.complete.post');

Route::get('users', [
    'as' => 'admin.users.index',
    'uses' => 'UserController@index',
    'middleware' => 'can:admin.users.index',
]);

Route::get('users/create', [
    'as' => 'admin.users.create',
    'uses' => 'UserController@create',
    'middleware' => 'can:admin.users.create',
]);

Route::post('users', [
    'as' => 'admin.users.store',
    'uses' => 'UserController@store',
    'middleware' => 'can:admin.users.create',
]);

Route::get('users/{id}/edit', [
    'as' => 'admin.users.edit',
    'uses' => 'UserController@edit',
    'middleware' => 'can:admin.users.edit',
]);

Route::put('users/{id}/edit', [
    'as' => 'admin.users.update',
    'uses' => 'UserController@update',
    'middleware' => 'can:admin.users.edit',
]);

Route::delete('users/{ids?}', [
    'as' => 'admin.users.destroy',
    'uses' => 'UserController@destroy',
    'middleware' => 'can:admin.users.destroy',
]);

Route::get('users/{id}/reset-password', [
    'as' => 'admin.users.reset_password',
    'uses' => 'UserResetPasswordController@store',
    'middleware' => 'can:admin.users.edit',
]);

Route::get('roles', [
    'as' => 'admin.roles.index',
    'uses' => 'RoleController@index',
    'middleware' => 'can:admin.roles.index',
]);

Route::get('roles/create', [
    'as' => 'admin.roles.create',
    'uses' => 'RoleController@create',
    'middleware' => 'can:admin.roles.create',
]);

Route::post('roles', [
    'as' => 'admin.roles.store',
    'uses' => 'RoleController@store',
    'middleware' => 'can:admin.roles.create',
]);

Route::get('roles/{id}/edit', [
    'as' => 'admin.roles.edit',
    'uses' => 'RoleController@edit',
    'middleware' => 'can:admin.roles.edit',
]);

Route::put('roles/{id}/edit', [
    'as' => 'admin.roles.update',
    'uses' => 'RoleController@update',
    'middleware' => 'can:admin.roles.edit',
]);

Route::delete('roles/{ids?}', [
    'as' => 'admin.roles.destroy',
    'uses' => 'RoleController@destroy',
    'middleware' => 'can:admin.roles.destroy',
]);

// Profile
Route::get('profile', [
    'as' => 'admin.profile.edit',
    'uses' => 'ProfileController@edit',
]);

Route::put('profile', [
    'as' => 'admin.profile.update',
    'uses' => 'ProfileController@update',
]);

// Page
Route::get('pages', [
    'as' => 'admin.pages.index',
    'uses' => 'PageController@index',
    'middleware' => 'can:admin.pages.index',
]);

Route::get('pages/create', [
    'as' => 'admin.pages.create',
    'uses' => 'PageController@create',
    'middleware' => 'can:admin.pages.create',
]);

Route::post('pages', [
    'as' => 'admin.pages.store',
    'uses' => 'PageController@store',
    'middleware' => 'can:admin.pages.create',
]);

Route::get('pages/{id}/edit', [
    'as' => 'admin.pages.edit',
    'uses' => 'PageController@edit',
    'middleware' => 'can:admin.pages.edit',
]);

Route::put('pages/{id}/edit', [
    'as' => 'admin.pages.update',
    'uses' => 'PageController@update',
    'middleware' => 'can:admin.pages.edit',
]);

Route::delete('pages/{ids?}', [
    'as' => 'admin.pages.destroy',
    'uses' => 'PageController@destroy',
    'middleware' => 'can:admin.pages.destroy',
]);

// Page
Route::get('pages', [
    'as' => 'admin.pages.index',
    'uses' => 'PageController@index',
    'middleware' => 'can:admin.pages.index',
]);

Route::get('pages/create', [
    'as' => 'admin.pages.create',
    'uses' => 'PageController@create',
    'middleware' => 'can:admin.pages.create',
]);

Route::post('pages', [
    'as' => 'admin.pages.store',
    'uses' => 'PageController@store',
    'middleware' => 'can:admin.pages.create',
]);

Route::get('pages/{id}/edit', [
    'as' => 'admin.pages.edit',
    'uses' => 'PageController@edit',
    'middleware' => 'can:admin.pages.edit',
]);

Route::put('pages/{id}/edit', [
    'as' => 'admin.pages.update',
    'uses' => 'PageController@update',
    'middleware' => 'can:admin.pages.edit',
]);

Route::delete('pages/{ids?}', [
    'as' => 'admin.pages.destroy',
    'uses' => 'PageController@destroy',
    'middleware' => 'can:admin.pages.destroy',
]);

// Storefront
Route::get('storefront', [
    'as' => 'admin.storefront.settings.edit',
    'uses' => 'StorefrontController@edit',
    'middleware' => 'can:admin.storefront.edit',
]);

Route::put('storefront', [
    'as' => 'admin.storefront.settings.update',
    'uses' => 'StorefrontController@update',
    'middleware' => 'can:admin.storefront.edit',
]);

// Storefront
Route::get('storefront', [
    'as' => 'admin.storefront.settings.edit',
    'uses' => 'StorefrontController@edit',
    'middleware' => 'can:admin.storefront.edit',
]);

Route::put('storefront', [
    'as' => 'admin.storefront.settings.update',
    'uses' => 'StorefrontController@update',
    'middleware' => 'can:admin.storefront.edit',
]);
