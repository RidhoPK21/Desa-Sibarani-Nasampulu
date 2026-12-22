<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Galeri extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['galeri', 'beranda'];

    protected $table = 'galeri';

    protected $fillable = ['judul', 'slug', 'deskripsi', 'tanggal', 'is_published'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Galeri> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function foto(): HasMany
    {
        return $this->hasMany(GaleriFoto::class)->orderBy('urutan')->orderBy('id');
    }
}
