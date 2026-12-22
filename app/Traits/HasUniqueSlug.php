<?php

namespace App\Traits;

use Illuminate\Support\Str;

// slug unik dari judul; ditambah sufiks acak pendek kalau bentrok (termasuk data yang soft-deleted)
trait HasUniqueSlug
{
    public static function generateUniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 200, '') ?: 'item';
        $slug = $base;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(6));
        }

        return $slug;
    }
}
