<?php

namespace NadrDev\Digiflazz\Providers;

use Illuminate\Support\ServiceProvider;
use NadrDev\Digiflazz\Http\DigiFlazzClient;
use NadrDev\Digiflazz\Http\WebhookHandler;

class DigiflazzServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/digiflazz.php',
            'digiflazz'
        );

        $this->app->singleton(DigiFlazzClient::class, function ($app) {
            $config = $app['config']->get('digiflazz');

            return new DigiFlazzClient(
                $config['username'],
                $config['api_key'],
                $config['production'],
                $config['http_client'] ?? null
            );
        });

        $this->app->singleton(WebhookHandler::class, function ($app) {
            $config = $app['config']->get('digiflazz');
            $apiKey = $config['webhook']['secret'] ?? $config['api_key'];

            return new WebhookHandler($apiKey);
        });

        $this->app->alias(DigiFlazzClient::class, 'digiflazz');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/digiflazz.php' => config_path('digiflazz.php'),
        ], 'digiflazz-config');
    }
}
