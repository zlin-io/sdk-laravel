# zlinio/laravel

Laravel wrapper for the [zlin.io](https://zlinio.com) URL shortener API client. Thin layer over
[`zlinio/sdk`](https://github.com/zlin-io/sdk-php) that adds a service provider, configuration file, and a facade.

- Auto-discovered service provider and `Zlinio` facade.
- Configuration via `config/zlinio.php` and environment variables.
- Supports Laravel 8 through 12.

## Install

```bash
composer require zlinio/laravel
```

The service provider and `Zlinio` facade are registered automatically via package discovery.

Publish the config file (optional):

```bash
php artisan vendor:publish --tag=zlinio-config
```

## Configure

Set the credentials in your `.env`:

```dotenv
ZLINIO_TOKEN=zlx_your_pro_plan_token
# Optional:
ZLINIO_BASE_URL=https://zlinio.com
ZLINIO_TIMEOUT=30
```

## Usage

Via the facade:

```php
use Zlinio\Laravel\Facades\Zlinio;

$link = Zlinio::createLink(['longUrl' => 'https://example.com', 'customAlias' => 'promo']);

$page = Zlinio::listLinks(['sort' => 'clicks', 'limit' => 20]);

$stats = Zlinio::getLinkStats('promo', ['from' => '2026-01-01', 'to' => '2026-01-31']);

$overview = Zlinio::getOverview();

Zlinio::deleteLink('promo');
```

Or resolve the underlying client from the container:

```php
use Zlinio\Sdk\Client;

public function __construct(private Client $zlinio) {}

// ...
$this->zlinio->getOverview();
```

## Error handling

The same exceptions as the base SDK are thrown — see
[`zlinio/sdk`](https://github.com/zlin-io/sdk-php#error-handling). Branch on the language-neutral `errorCode()`:

```php
use Zlinio\Sdk\Exception\ApiException;

try {
    Zlinio::getLink('missing');
} catch (ApiException $error) {
    if ($error->errorCode() === 'link_not_found') {
        abort(404);
    }
}
```

## Custom transport

Bind your own `Zlinio\Sdk\Http\Transport` implementation in the container and the provider will
use it (handy for tests, or to route through a PSR-18 client):

```php
$this->app->instance(\Zlinio\Sdk\Http\Transport::class, new MyTransport());
```

## Development

```bash
composer install
composer test   # phpunit via Orchestra Testbench
```
