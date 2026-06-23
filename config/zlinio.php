<?php

declare(strict_types=1);

return [
    /*
     | Pro-plan API token (prefixed `zlx_`), created from the zlin.io dashboard.
     */
    'token' => env('ZLINIO_TOKEN'),

    /*
     | API root URL. Override only for self-hosted or staging environments.
     */
    'base_url' => env('ZLINIO_BASE_URL', 'https://zlinio.com'),

    /*
     | Per-request timeout, in seconds.
     */
    'timeout' => (int) env('ZLINIO_TIMEOUT', 30),
];
