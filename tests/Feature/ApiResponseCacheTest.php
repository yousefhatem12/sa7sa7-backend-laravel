<?php

namespace Tests\Feature;

use App\Http\Middleware\CachePublicApiResponses;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ApiResponseCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'api-cache.enabled' => true,
            'api-cache.ttl' => 60,
            'cache.default' => 'array',
        ]);

        Cache::flush();
    }

    public function test_public_api_responses_are_cached(): void
    {
        $middleware = new CachePublicApiResponses();
        $calls = 0;
        $next = function () use (&$calls): JsonResponse {
            $calls++;

            return new JsonResponse(['calls' => $calls]);
        };

        $request = Request::create('/api/home', 'GET');

        $first = $middleware->handle($request, $next);
        $second = $middleware->handle($request, $next);

        $this->assertSame('MISS', $first->headers->get('X-Sa7sa7-Cache'));
        $this->assertSame('HIT', $second->headers->get('X-Sa7sa7-Cache'));
        $this->assertSame('{"calls":1}', $second->getContent());
        $this->assertSame(1, $calls);
        $this->assertStringContainsString('s-maxage=60', (string) $second->headers->get('Cache-Control'));
    }

    public function test_bypass_header_and_authenticated_requests_skip_the_cache(): void
    {
        $middleware = new CachePublicApiResponses();
        $calls = 0;
        $next = function () use (&$calls): JsonResponse {
            $calls++;

            return new JsonResponse(['calls' => $calls]);
        };

        $bypass = Request::create('/api/home', 'GET', [], [], [], [
            'HTTP_X_API_CACHE_BYPASS' => '1',
        ]);

        $authenticated = Request::create('/api/home', 'GET', [], [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer test-token',
        ]);

        foreach ([$bypass, $bypass, $authenticated, $authenticated] as $request) {
            $response = $middleware->handle($request, $next);
            $this->assertNull($response->headers->get('X-Sa7sa7-Cache'));
        }

        $this->assertSame(4, $calls);
    }

    public function test_cms_writes_invalidate_cached_responses(): void
    {
        $middleware = new CachePublicApiResponses();
        $calls = 0;
        $next = function () use (&$calls): JsonResponse {
            $calls++;

            return new JsonResponse(['calls' => $calls]);
        };

        $request = Request::create('/api/home', 'GET');

        $middleware->handle($request, $next);
        $cached = $middleware->handle($request, $next);

        $this->assertSame('HIT', $cached->headers->get('X-Sa7sa7-Cache'));

        Page::create([
            'title' => 'Cache invalidation test',
            'slug' => 'cache-invalidation-test',
        ]);

        $fresh = $middleware->handle($request, $next);

        $this->assertSame('MISS', $fresh->headers->get('X-Sa7sa7-Cache'));
        $this->assertSame('{"calls":2}', $fresh->getContent());
        $this->assertSame(2, $calls);
    }
}
