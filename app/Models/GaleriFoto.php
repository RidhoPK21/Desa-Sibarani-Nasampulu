<?php

namespace App\Models;

use App\Support\PublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class GaleriFoto extends Model
{
    protected $table = 'galeri_foto';

    protected $fillable = ['path', 'keterangan', 'urutan'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    protected static function booted(): void
    {
        $flush = fn () => DB::afterCommit(fn () => PublicCache::flush(...Galeri::PUBLIC_CACHE_GROUPS));
        static::saved($flush);
        static::deleted($flush);
    }

    public function galeri(): BelongsTo
    {
        return $this->belongsTo(Galeri::class);
    }
}
