<?php

namespace AbolfazlAhmadi\LaravelZarinpal;

use AbolfazlAhmadi\LaravelZarinpal\Services\ZarinpalService;
use Illuminate\Support\ServiceProvider;

class ZarinpalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/zarinpal.php',
            'zarinpal'
        );

        $this->app->singleton(ZarinpalService::class, function () {
            return new ZarinpalService();
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/zarinpal.php' => config_path('zarinpal.php'),
        ], 'zarinpal-config');
    }
}