<?php

declare(strict_types=1);

namespace Zlinio\Laravel\Tests;

use Illuminate\Support\ServiceProvider;
use Orchestra\Testbench\TestCase;
use Zlinio\Laravel\Facades\Zlinio;
use Zlinio\Laravel\ZlinioServiceProvider;
use Zlinio\Sdk\Client;
use Zlinio\Sdk\Http\Response;
use Zlinio\Sdk\Http\Transport;

final class ServiceProviderTest extends TestCase
{
    /**
     * @param \Illuminate\Foundation\Application $app
     *
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [ZlinioServiceProvider::class];
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     *
     * @return array<string, class-string>
     */
    protected function getPackageAliases($app): array
    {
        return ['Zlinio' => Zlinio::class];
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     */
    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('zlinio.token', 'zlx_from_config');
        $app['config']->set('zlinio.base_url', 'https://example.test');
        $app['config']->set('zlinio.timeout', 12);
    }

    public function testClientIsRegisteredAsSingleton(): void
    {
        $first = $this->app->make(Client::class);
        $second = $this->app->make(Client::class);

        $this->assertInstanceOf(Client::class, $first);
        $this->assertSame($first, $second);
    }

    public function testFacadeResolvesToTheClient(): void
    {
        $this->assertInstanceOf(Client::class, Zlinio::getFacadeRoot());
    }

    public function testConfigIsForwardedToTheClient(): void
    {
        $transport = new RecordingTransport(new Response(200, (string) json_encode([
            'totalClicks' => 7,
            'clicks30d' => 2,
            'deltaPct' => null,
            'topLink' => null,
        ])));
        $this->app->instance(Transport::class, $transport);

        $overview = Zlinio::getOverview();

        $this->assertSame(7, $overview['totalClicks']);
        $this->assertSame('https://example.test/api/stats/overview', $transport->lastUrl);
        $this->assertSame('Bearer zlx_from_config', $transport->lastHeaders['Authorization']);
    }

    public function testConfigIsPublishable(): void
    {
        $this->assertArrayHasKey('zlinio-config', ServiceProvider::$publishGroups);
    }
}
