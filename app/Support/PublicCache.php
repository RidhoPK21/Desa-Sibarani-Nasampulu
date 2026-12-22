<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

// cache response publik per grup modul; invalidasi dengan mengganti versi grup (portabel untuk semua driver, tanpa tags)
final class PublicCache
{
    public static function remember(string $group, string $key, Closure $callback): mixed
    {
        $ttl = (int) config('desa.public_cache_ttl', 600);
        if ($ttl <= 0) {
            return $callback();
        }

        return Cache::remember("public:{$group}:".self::version($group).":{$key}", $ttl, $callback);
    }

    public static function flush(string ...$groups): void
    {
        foreach ($groups as $group) {
            Cache::forever("public:{$group}:version", (string) Str::ulid());
        }
    }

    private static function version(string $group): string
    {
        return Cache::rememberForever("public:{$group}:version", fn () => (string) Str::ulid());
    }
}
