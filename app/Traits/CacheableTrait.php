<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait CacheableTrait
{
    protected function cacheRemember(string $key, int $seconds, \Closure $callback)
    {
        return Cache::remember($key, $seconds, $callback);
    }

    protected function cacheForget(string|array $keys): void
    {
        foreach (array_filter((array) $keys) as $key) {
            Cache::forget($key);
        }
    }

    protected function cacheForgetByPattern(string $prefix): void
    {
        // Database cache driver has no native pattern-delete, so we track
        // known keys explicitly per-entity instead of relying on wildcard flush.
        Cache::forget($prefix);
    }
}