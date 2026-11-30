<?php

namespace App\Http\Middleware;

use App\Support\CmsCache;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachePublicApiResponses
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->shouldCache($request)) {
            return $next($request);
        }

        $key = CmsCache::key('response:' . sha1($request->fullUrl()));
        $cached = Cache::get($key);

        if (is_array($cached) && isset($cached['content'], $cached['status'], $cached['headers'])) {
            return response()
                ->make($cached['content'], (int) $cached['status'], $this->cleanHeaders($cached['headers']))
                ->header('X-Sa7sa7-Cache', 'HIT')
                ->header('Cache-Control', $this->cacheControl());
        }

        $response = $next($request);

        if (! $response instanceof JsonResponse || $response->getStatusCode() !== Response::HTTP_OK) {
            return $response;
        }

        Cache::put($key, [
            'content' => $response->getContent(),
            'status' => $response->getStatusCode(),
            'headers' => $response->headers->all(),
        ], (int) config('api-cache.ttl'));

        return $response
            ->header('X-Sa7sa7-Cache', 'MISS')
            ->header('Cache-Control', $this->cacheControl());
    }

    private function shouldCache(Request $request): bool
    {
        if (! config('api-cache.enabled')) {
            return false;
        }

        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->hasHeader('X-API-Cache-Bypass')) {
            return false;
        }

        $path = $request->path();

        if (! str_starts_with($path, 'api/') || str_starts_with($path, 'api/auth/')) {
            return false;
        }

        // Never serve a cached body to an authenticated/stateful request;
        // responses may be personalized and must not leak between visitors.
        if ($request->hasHeader('Authorization') || $request->bearerToken() !== null) {
            return false;
        }

        return ! $request->hasCookie((string) config('session.cookie', 'laravel_session'));
    }

    private function cacheControl(): string
    {
        $ttl = (int) config('api-cache.ttl');

        // CDNs/proxies may reuse the response; browsers revalidate so admin
        // changes are visible as soon as the CMS version key is bumped.
        return "public, s-maxage={$ttl}, max-age=0, must-revalidate";
    }

    /**
     * @param  array<string, array<int, string>>  $headers
     * @return array<string, array<int, string>>
     */
    private function cleanHeaders(array $headers): array
    {
        unset(
            $headers['content-length'],
            $headers['date'],
            $headers['connection'],
            $headers['set-cookie'],
            $headers['x-sa7sa7-cache'],
        );

        return $headers;
    }
}
