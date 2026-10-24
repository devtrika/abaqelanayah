<?php

use Illuminate\Support\Facades\Route;

// Category
Route::get('categories', 'CategoryController@index')->name('categories.index');

Route::get('categories/{category}/products', 'CategoryProductController@index')->name('categories.products.index');

// Category
Route::get('categories', 'CategoryController@index')->name('categories.index');

Route::get('categories/{category}/products', 'CategoryProductController@index')->name('categories.products.index');

// Account
Route::middleware('auth')->group(function () {
    Route::get('account', 'AccountDashboardController@index')->name('account.dashboard.index');

    Route::get('account/profile', 'AccountProfileController@edit')->name('account.profile.edit');
    Route::put('account/profile', 'AccountProfileController@update')->name('account.profile.update');

    Route::get('account/orders', 'AccountOrderController@index')->name('account.orders.index');
    Route::get('account/orders/{id}', 'AccountOrderController@show')->name('account.orders.show');

    Route::get('account/wishlist', 'AccountWishlistController@index')->name('account.wishlist.index');

    Route::get('account/reviews', 'AccountReviewController@index')->name('account.reviews.index');
});

// Account
Route::middleware('auth')->group(function () {
    Route::get('account', 'AccountDashboardController@index')->name('account.dashboard.index');

    Route::get('account/profile', 'AccountProfileController@edit')->name('account.profile.edit');
    Route::put('account/profile', 'AccountProfileController@update')->name('account.profile.update');

    Route::get('account/orders', 'AccountOrderController@index')->name('account.orders.index');
    Route::get('account/orders/{id}', 'AccountOrderController@show')->name('account.orders.show');

    Route::get('account/wishlist', 'AccountWishlistController@index')->name('account.wishlist.index');

    Route::get('account/reviews', 'AccountReviewController@index')->name('account.reviews.index');
});

// Brand
Route::get('brands', 'BrandController@index')->name('brands.index');
Route::get('partners', 'BrandController@partners')->name('brands.partners');
Route::get('partners/{id}', 'BrandController@partnerShow')->name('brands.partner.show');

Route::get('brands/{brand}/products', 'BrandProductController@index')->name('brands.products.index');

// Brand
Route::get('brands', 'BrandController@index')->name('brands.index');
Route::get('partners', 'BrandController@partners')->name('brands.partners');
Route::get('partners/{id}', 'BrandController@partnerShow')->name('brands.partner.show');

Route::get('brands/{brand}/products', 'BrandProductController@index')->name('brands.products.index');

// Cart
Route::get('cart', 'CartController@index')->name('cart.index');

Route::post('cart/items', 'CartItemController@store')->name('cart.items.store');
Route::put('cart/items/{cartItemId}', 'CartItemController@update')->name('cart.items.update');
Route::delete('cart/items/{cartItemId}', 'CartItemController@destroy')->name('cart.items.destroy');

Route::post('cart/clear', 'CartClearController@store')->name('cart.clear.store');

Route::post('cart/shipping-method', 'CartShippingMethodController@store')->name('cart.shipping_method.store');

Route::get('cart/cross-sell-products', 'CartCrossSellProductsController@index')->name('cart.cross_sell_products.index');

// Cart
Route::get('cart', 'CartController@index')->name('cart.index');

Route::post('cart/items', 'CartItemController@store')->name('cart.items.store');
Route::put('cart/items/{cartItemId}', 'CartItemController@update')->name('cart.items.update');
Route::delete('cart/items/{cartItemId}', 'CartItemController@destroy')->name('cart.items.destroy');

Route::post('cart/clear', 'CartClearController@store')->name('cart.clear.store');

Route::post('cart/shipping-method', 'CartShippingMethodController@store')->name('cart.shipping_method.store');

Route::get('cart/cross-sell-products', 'CartCrossSellProductsController@index')->name('cart.cross_sell_products.index');

// Checkout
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

// Checkout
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

// Compare
Route::get('compare', 'CompareController@index')->name('compare.index');
Route::post('compare', 'CompareController@store')->name('compare.store');
Route::delete('compare/{productId}', 'CompareController@destroy')->name('compare.destroy');

Route::get('compare/related-products', 'CompareRelatedProductController@index')->name('compare.related_products.index');

// Compare
Route::get('compare', 'CompareController@index')->name('compare.index');
Route::post('compare', 'CompareController@store')->name('compare.store');
Route::delete('compare/{productId}', 'CompareController@destroy')->name('compare.destroy');

Route::get('compare/related-products', 'CompareRelatedProductController@index')->name('compare.related_products.index');

// Contact
Route::get('contact', 'ContactController@create')->name('contact.create');
Route::post('contact', 'ContactController@store')->name('contact.store');

// Contact
Route::get('contact', 'ContactController@create')->name('contact.create');
Route::post('contact', 'ContactController@store')->name('contact.store');

// Coupon
Route::post('cart/coupon', 'CartCouponController@store')->name('cart.coupon.store');
Route::delete('cart/coupon', 'CartCouponController@destroy')->name('cart.coupon.destroy');

// Coupon
Route::post('cart/coupon', 'CartCouponController@store')->name('cart.coupon.store');
Route::delete('cart/coupon', 'CartCouponController@destroy')->name('cart.coupon.destroy');

// Currency
Route::get('current-currency/{code}', 'CurrentCurrencyController@store')->name('current_currency.store');

// Currency
Route::get('current-currency/{code}', 'CurrentCurrencyController@store')->name('current_currency.store');

// Newsletter
Route::post('subscribers', 'SubscriberController@store')->name('subscribers.store');

// Newsletter
Route::post('subscribers', 'SubscriberController@store')->name('subscribers.store');

// Product
Route::get('products', 'ProductController@index')->name('products.index');
Route::get('bundles', 'ProductController@bundles')->name('products.bundles');
Route::get('bundles/{id}', 'ProductController@bundless');
Route::get('products/{slug}', 'ProductController@show')->name('products.show');

Route::get('suggestions', 'SuggestionController@index')->name('suggestions.index');

Route::post('products/{id}/price', 'ProductPriceController@show')->name('products.price.show');

// Product
Route::get('products', 'ProductController@index')->name('products.index');
Route::get('bundles', 'ProductController@bundles')->name('products.bundles');
Route::get('bundles/{id}', 'ProductController@bundless');
Route::get('products/{slug}', 'ProductController@show')->name('products.show');

Route::get('suggestions', 'SuggestionController@index')->name('suggestions.index');

Route::post('products/{id}/price', 'ProductPriceController@show')->name('products.price.show');

// Review
Route::get('products/{productId}/reviews', 'ProductReviewController@index')->name('products.reviews.index');
Route::post('products/{productId}/reviews', 'ProductReviewController@store')->name('products.reviews.store');

// Review
Route::get('products/{productId}/reviews', 'ProductReviewController@index')->name('products.reviews.index');
Route::post('products/{productId}/reviews', 'ProductReviewController@store')->name('products.reviews.store');

// Tag
Route::get('tags/{tag}/products', 'TagProductController@index')->name('tags.products.index');

// Tag
Route::get('tags/{tag}/products', 'TagProductController@index')->name('tags.products.index');

// Tax
Route::post('cart/taxes', 'CartTaxController@store')->name('cart.taxes.store');

// Tax
Route::post('cart/taxes', 'CartTaxController@store')->name('cart.taxes.store');

// User
Route::get('login', 'AuthController@getLogin')->name('login');
Route::post('login', 'AuthController@postLogin')->name('login.post');

Route::get('login/{provider}', 'AuthController@redirectToProvider')->name('login.redirect');
Route::get('login/{provider}/callback', 'AuthController@handleProviderCallback')->name('login.callback');

Route::get('logout', 'AuthController@getLogout')->name('logout');

Route::get('register', 'AuthController@getRegister')->name('register');
Route::post('register', 'AuthController@postRegister')->name('register.post');

Route::get('password/reset', 'AuthController@getReset')->name('reset');
Route::post('password/reset', 'AuthController@postReset')->name('reset.post');
Route::get('password/reset/{email}/{code}', 'AuthController@getResetComplete')->name('reset.complete');
Route::post('password/reset/{email}/{code}', 'AuthController@postResetComplete')->name('reset.complete.post');

Route::get('activateaccount/{active}', 'AuthController@activateaccount')->name('activateaccount');

// User
Route::get('login', 'AuthController@getLogin')->name('login');
Route::post('login', 'AuthController@postLogin')->name('login.post');

Route::get('login/{provider}', 'AuthController@redirectToProvider')->name('login.redirect');
Route::get('login/{provider}/callback', 'AuthController@handleProviderCallback')->name('login.callback');

Route::get('logout', 'AuthController@getLogout')->name('logout');

Route::get('register', 'AuthController@getRegister')->name('register');
Route::post('register', 'AuthController@postRegister')->name('register.post');

Route::get('password/reset', 'AuthController@getReset')->name('reset');
Route::post('password/reset', 'AuthController@postReset')->name('reset.post');
Route::get('password/reset/{email}/{code}', 'AuthController@getResetComplete')->name('reset.complete');
Route::post('password/reset/{email}/{code}', 'AuthController@postResetComplete')->name('reset.complete.post');

Route::get('activateaccount/{active}', 'AuthController@activateaccount')->name('activateaccount');

// Wishlist
Route::middleware('auth')->group(function () {
    Route::post('wishlist', 'WishlistController@store')->name('wishlist.store');
    Route::delete('wishlist/{productId}', 'WishlistController@destroy')->name('wishlist.destroy');

    Route::get('wishlist/products', 'WishlistProductController@index')->name('wishlist.products.index');
});

// Wishlist
Route::middleware('auth')->group(function () {
    Route::post('wishlist', 'WishlistController@store')->name('wishlist.store');
    Route::delete('wishlist/{productId}', 'WishlistController@destroy')->name('wishlist.destroy');

    Route::get('wishlist/products', 'WishlistProductController@index')->name('wishlist.products.index');
});

// Support
Route::get('countries/{code}/states', 'CountryStateController@index')->name('countries.states.index');

// Support
Route::get('countries/{code}/states', 'CountryStateController@index')->name('countries.states.index');

// Storefront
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
Route::get('mybill/{id}', '\App\Http\Controllers\Website\AccountOrderController@mybill')->name('mybill');


Route::get('/nbk/{id}', 'FlashSaleProductController@nbk');

Route::post('importbulkproducts', 'FlashSaleProductController@importbulkproducts');
Route::post('updatesbulkproducts', 'FlashSaleProductController@updatesbulkproducts');

// Storefront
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
Route::get('mybill/{id}', '\App\Http\Controllers\Website\AccountOrderController@mybill')->name('mybill');


Route::get('/nbk/{id}', 'FlashSaleProductController@nbk');

Route::post('importbulkproducts', 'FlashSaleProductController@importbulkproducts');
Route::post('updatesbulkproducts', 'FlashSaleProductController@updatesbulkproducts');

// Page
Route::get('/', 'HomeController@index')->name('home');
