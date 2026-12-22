<?php

namespace App\Models;

use App\Enums\KategoriLokasi;
use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lokasi extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['lokasi', 'peta', 'beranda'];

    protected $table = 'lokasi';

    protected $fillable = ['kategori', 'nama', 'slug', 'deskripsi', 'alamat', 'dusun_id', 'latitude', 'longitude', 'telepon', 'jam_operasional', 'is_published'];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriLokasi::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Lokasi> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }
}
