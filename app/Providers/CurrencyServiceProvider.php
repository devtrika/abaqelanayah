<?php

namespace App\Providers;

use App\Traits\AddsAsset;
use Illuminate\Support\ServiceProvider;
use App\Admin\Ui\Facades\TabManager;
use Illuminate\Console\Scheduling\Schedule;
use App\Admin\CurrencyRateTabs;
use App\Console\Commands\RefreshCurrencyRatesCommand;

class CurrencyServiceProvider extends ServiceProvider
{
    use AddsAsset;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! config('app.installed')) {
            return;
        }

        TabManager::register('currency_rates', CurrencyRateTabs::class);

        $this->addAdminAssets('admin.currency_rates.index', ['admin.currency.js']);

        if ($this->app->runningInConsole() && setting('auto_refresh_currency_rates', false)) {
            $this->commands(RefreshCurrencyRatesCommand::class);

            $this->registerScheduler();
        }
    }

    private function registerScheduler()
    {
        $this->app->booted(function ($app) {
            $frequency = setting('auto_refresh_currency_rate_frequency');

            if (in_array($frequency, ['daily', 'weekly', 'monthly'])) {
                $app[Schedule::class]->command(RefreshCurrencyRatesCommand::class)->{$frequency}();
            }
        });
    }
}
