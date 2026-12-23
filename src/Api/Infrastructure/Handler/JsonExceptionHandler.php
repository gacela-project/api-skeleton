<?php

declare(strict_types=1);

namespace App\Api\Infrastructure\Handler;

use Gacela\Router\Entities\JsonResponse;
use Throwable;

final class JsonExceptionHandler
{
    public function __invoke(Throwable $throwable): JsonResponse
    {
        // The client never sees internal details, so the log has to.
        error_log("Uncaught {$throwable}");

        return new JsonResponse(['error' => 'Internal Server Error'], status: 500);
    }
}
