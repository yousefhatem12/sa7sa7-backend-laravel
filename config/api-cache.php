<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Public API response cache
    |--------------------------------------------------------------------------
    |
    | Cached responses are versioned. Any CMS write bumps the version key, so
    | admins see their changes immediately without waiting for the TTL.
    |
    */
    'enabled' => env('API_CACHE_ENABLED', true),

    'ttl' => (int) env('API_CACHE_TTL', 300),

    'version_key' => env('API_CACHE_VERSION_KEY', 'sa7sa7:cms:version'),

    'prefix' => env('API_CACHE_PREFIX', 'sa7sa7:api:'),
];
