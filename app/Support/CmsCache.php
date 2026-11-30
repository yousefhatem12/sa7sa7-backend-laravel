<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class CmsCache
{
    public static function enabled(): bool
    {
        return (bool) config('api-cache.enabled');
    }

    public static function key(string $suffix): string
    {
        return config('api-cache.prefix') . self::version() . ':' . $suffix;
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public static function remember(string $suffix, callable $callback, ?int $ttl = null): mixed
    {
        if (! self::enabled()) {
            return $callback();
        }

        return Cache::remember(
            self::key($suffix),
            $ttl ?? (int) config('api-cache.ttl'),
            $callback,
        );
    }

    public static function invalidate(): void
    {
        if (! self::enabled()) {
            return;
        }

        $versionKey = (string) config('api-cache.version_key');

        if (! Cache::has($versionKey)) {
            Cache::forever($versionKey, 1);
        }

        Cache::increment($versionKey);
    }

    public static function version(): int
    {
        return (int) (Cache::get((string) config('api-cache.version_key'), 1));
    }
}
