<?php

namespace App\Providers;

use App\Cart\Cart;
use Illuminate\Support\ServiceProvider;
use App\Http\Middleware\CheckCartStock;
use App\Http\Middleware\CheckCouponUsageLimit;
use App\Http\Middleware\RedirectIfCartIsEmpty;

class CartServiceProvider extends ServiceProvider
{
    /**
     * Array of checkout module specific middleware.
     *
     * @var array
     */
    private $middleware = [
        'check_stock' => CheckCartStock::class,
        'cart_not_empty' => RedirectIfCartIsEmpty::class,
        'check_coupon_usage_limit' => CheckCouponUsageLimit::class,
    ];

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        foreach ($this->middleware as $name => $middleware) {
            $this->app['router']->aliasMiddleware($name, $middleware);
        }
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(Cart::class, function ($app) {
            return new Cart(
                $app['session'],
                $app['events'],
                'cart',
                session()->getId(),
                config('fleetcart.modules.cart.config')
            );
        });

        $this->app->alias(Cart::class, 'cart');
    }
}
