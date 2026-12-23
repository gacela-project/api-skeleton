<?php

declare(strict_types=1);

namespace App\Api\Infrastructure\Handler;

use Gacela\Router\Entities\JsonResponse;
use Gacela\Router\Exceptions\MethodNotAllowed405Exception;

final class JsonMethodNotAllowedHandler
{
    public function __invoke(MethodNotAllowed405Exception $exception): JsonResponse
    {
        return new JsonResponse(
            ['error' => 'Method Not Allowed'],
            ['Allow: ' . implode(', ', $exception->allowedMethods())],
            status: 405,
        );
    }
}
