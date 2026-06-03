<?php

namespace SerwerSms;

use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/serwersms.php',
            'serwersms'
        );

        $this->app->singleton('sms', function ($app) {
            $cfg = $app['config']['serwersms'];

            return new SerwerSMS(
                $cfg['username'],
                $cfg['password'],
                $cfg['api_url'],
                $cfg['format'],
                $cfg['ssl_verify'] ?? true,
                $cfg['timeout'] ?? 30
            );
        });

        $this->app->alias('sms', SerwerSMS::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/serwersms.php' => config_path('serwersms.php'),
            ], 'serwersms-config');
        }
    }
}
