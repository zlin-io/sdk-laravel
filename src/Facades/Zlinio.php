<?php

declare(strict_types=1);

namespace Zlinio\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Zlinio\Sdk\Client;

/**
 * Facade for the zlin.io API client.
 *
 * @method static array createLink(array $input)
 * @method static array listLinks(array $query = [])
 * @method static array getLink(string $slug)
 * @method static void deleteLink(string $slug)
 * @method static array getLinkStats(string $slug, array $query)
 * @method static array getOverview()
 *
 * @see \Zlinio\Sdk\Client
 */
final class Zlinio extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
