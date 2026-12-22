<?php

namespace App\Traits;

use App\Support\PublicCache;
use Illuminate\Support\Facades\DB;

// model yang memakai trait ini wajib punya const PUBLIC_CACHE_GROUPS; cache publik dibuang setelah transaksi commit
// (kalau dibuang sebelum commit, request lain bisa mengisi ulang cache dengan data lama)
trait FlushesPublicCache
{
    protected static function bootFlushesPublicCache(): void
    {
        $flush = fn () => DB::afterCommit(fn () => PublicCache::flush(...static::PUBLIC_CACHE_GROUPS));

        static::saved($flush);
        static::deleted($flush);
    }
}
