<?php

declare(strict_types=1);

namespace AppTest\Feature\Api;

use App\Api\Infrastructure\Plugin\ApiRoutesPlugin;
use Gacela\Router\Configure\Routes;
use Gacela\Router\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use TypeError;

final class ErrorResponseTest extends TestCase
{
    /**
     * @param list<string> $headers
     */
    #[DataProvider('provideRequests')]
    #[RunInSeparateProcess]
    public function test_answers_with_the_status_headers_and_json_body(
        string $method,
        string $uri,
        int $status,
        string $body,
        array $headers,
    ): void {
        require __DIR__ . '/header.php';
        $GLOBALS['sentHeaders'] = [];
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['REQUEST_URI'] = $uri;
        ini_set('error_log', '/dev/null');

        $router = new Router();
        (new ApiRoutesPlugin())($router);
        $router->configure(static function (Routes $routes): void {
            $routes->get('broken/route', static fn (): string => throw new TypeError('secret detail'));
        });

        $this->expectOutputString($body);
        $router->run();

        self::assertSame($status, http_response_code());
        self::assertContains('Access-Control-Allow-Origin: *', $GLOBALS['sentHeaders']);
        self::assertSame([], array_diff($headers, $GLOBALS['sentHeaders']));
    }

    /**
     * @return iterable<string, array{string, string, int, string, list<string>}>
     */
    public static function provideRequests(): iterable
    {
        yield 'unknown path' => ['GET', '/not/found', 404, '{"error":"Not Found"}', ['Content-Type: application/json']];
        yield 'wrong method' => ['POST', '/health', 405, '{"error":"Method Not Allowed"}', ['Content-Type: application/json', 'Allow: GET, HEAD']];
        yield 'PHP error' => ['GET', '/broken/route', 500, '{"error":"Internal Server Error"}', ['Content-Type: application/json']];
        yield 'CORS preflight' => ['OPTIONS', '/health', 204, '', ['Access-Control-Allow-Headers: Content-Type, Authorization']];
    }
}
