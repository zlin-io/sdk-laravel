<?php

declare(strict_types=1);

namespace Zlinio\Laravel;

use Illuminate\Support\ServiceProvider;
use Zlinio\Sdk\Client;
use Zlinio\Sdk\Http\Transport;

/**
 * Registers the zlin.io {@see Client} as a singleton, configured from `config/zlinio.php`.
 */
final class ZlinioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/zlinio.php', 'zlinio');

        $this->app->singleton(Client::class, function ($app): Client {
            $config = $app['config']['zlinio'];
            // An app may bind its own Transport (e.g. a PSR-18 adapter or a test double);
            // otherwise the client falls back to its default cURL transport.
            $transport = $app->bound(Transport::class) ? $app->make(Transport::class) : null;

            return new Client(
                (string) ($config['token'] ?? ''),
                [
                    'base_url' => (string) ($config['base_url'] ?? 'https://zlinio.com'),
                    'timeout' => (int) ($config['timeout'] ?? 30),
                ],
                $transport
            );
        });

        $this->app->alias(Client::class, 'zlinio');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/zlinio.php' => $this->app->configPath('zlinio.php'),
            ], 'zlinio-config');
        }
    }
}
