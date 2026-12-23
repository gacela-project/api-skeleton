<?php

declare(strict_types=1);

// The CLI keeps no headers, so these stand in for header() where the app and the router call it.

namespace App\Api\Infrastructure\Middleware {
    function header(string $header): void
    {
        $GLOBALS['sentHeaders'][] = $header;
    }
}

namespace Gacela\Router\Entities {
    function header(string $header): void
    {
        $GLOBALS['sentHeaders'][] = $header;
    }
}
