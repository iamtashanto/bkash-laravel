<?php
declare(strict_types=1);

namespace IamTaShanto\BkashLaravel;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use IamTaShanto\Bkash\Client;

final class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/bkash.php', 'bkash');
        $this->app->singleton(Client::class, static function (Application $app): Client {
            $config = $app['config'];

            return new Client(
                (string) $config->get('bkash.bridge_url'),
                (string) $config->get('bkash.bridge_token'),
                (int) $config->get('bkash.timeout_seconds', 30),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/bkash.php' => config_path('bkash.php'),
        ], 'bkash-config');
    }
}
