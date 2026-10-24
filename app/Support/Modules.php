<?php

namespace App\Support;

/**
 * The application's feature areas, in the order they used to be loaded as
 * modules. Permissions, admin assets and the admin sidebar are grouped by them.
 */
class Modules
{
    const ALL = [
        'Core' => 'core',
        'Translation' => 'translation',
        'Admin' => 'admin',
        'Setting' => 'setting',
        'Category' => 'category',
        'Media' => 'media',
        'Menu' => 'menu',
        'Account' => 'account',
        'Attribute' => 'attribute',
        'Brand' => 'brand',
        'Cart' => 'cart',
        'Checkout' => 'checkout',
        'Compare' => 'compare',
        'Contact' => 'contact',
        'Coupon' => 'coupon',
        'Currency' => 'currency',
        'FlashSale' => 'flashsale',
        'Newsletter' => 'newsletter',
        'Option' => 'option',
        'Order' => 'order',
        'Payment' => 'payment',
        'Product' => 'product',
        'Report' => 'report',
        'Review' => 'review',
        'Shipping' => 'shipping',
        'Slider' => 'slider',
        'Tag' => 'tag',
        'Tax' => 'tax',
        'Transaction' => 'transaction',
        'User' => 'user',
        'Wishlist' => 'wishlist',
        'Meta' => 'meta',
        'Support' => 'support',
        'Page' => 'page',
    ];

    const THEME = 'Storefront';

    const SIDEBAR_EXTENDERS = [
        \App\Sidebar\StorefrontSidebarExtender::class,
        \App\Sidebar\TranslationSidebarExtender::class,
        \App\Sidebar\AdminSidebarExtender::class,
        \App\Sidebar\SettingSidebarExtender::class,
        \App\Sidebar\CategorySidebarExtender::class,
        \App\Sidebar\MediaSidebarExtender::class,
        \App\Sidebar\MenuSidebarExtender::class,
        \App\Sidebar\AttributeSidebarExtender::class,
        \App\Sidebar\BrandSidebarExtender::class,
        \App\Sidebar\CouponSidebarExtender::class,
        \App\Sidebar\CurrencySidebarExtender::class,
        \App\Sidebar\FlashSaleSidebarExtender::class,
        \App\Sidebar\OptionSidebarExtender::class,
        \App\Sidebar\OrderSidebarExtender::class,
        \App\Sidebar\ProductSidebarExtender::class,
        \App\Sidebar\ReportSidebarExtender::class,
        \App\Sidebar\ReviewSidebarExtender::class,
        \App\Sidebar\SliderSidebarExtender::class,
        \App\Sidebar\TagSidebarExtender::class,
        \App\Sidebar\TaxSidebarExtender::class,
        \App\Sidebar\TransactionSidebarExtender::class,
        \App\Sidebar\UserSidebarExtender::class,
        \App\Sidebar\PageSidebarExtender::class,
    ];

    /**
     * Module name => alias.
     *
     * @return array
     */
    public static function all()
    {
        return self::ALL;
    }
}
