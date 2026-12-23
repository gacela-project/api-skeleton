<?php

declare(strict_types=1);

namespace App\Api\Infrastructure\Handler;

use Gacela\Router\Entities\JsonResponse;
use Gacela\Router\Exceptions\NotFound404Exception;

final class JsonNotFoundHandler
{
    public function __invoke(NotFound404Exception $exception): JsonResponse
    {
        return new JsonResponse(['error' => 'Not Found'], status: 404);
    }
}
