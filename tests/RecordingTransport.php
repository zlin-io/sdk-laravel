<?php

declare(strict_types=1);

namespace Zlinio\Laravel\Tests;

use Zlinio\Sdk\Http\Response;
use Zlinio\Sdk\Http\Transport;

/**
 * A {@see Transport} double that records the last request and replays a canned response.
 */
final class RecordingTransport implements Transport
{
    /** @var Response */
    private $response;

    /** @var string|null */
    public $lastUrl;

    /** @var string|null */
    public $lastMethod;

    /** @var array<string, string> */
    public $lastHeaders = [];

    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    public function send(string $method, string $url, array $headers, ?string $body): Response
    {
        $this->lastMethod = $method;
        $this->lastUrl = $url;
        $this->lastHeaders = $headers;

        return $this->response;
    }
}
