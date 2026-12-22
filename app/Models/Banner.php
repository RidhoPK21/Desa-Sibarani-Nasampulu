<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['banner', 'beranda'];

    protected $table = 'banner';

    protected $fillable = ['judul', 'deskripsi', 'gambar', 'tautan', 'urutan', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'urutan' => 'integer'];
    }

    /** @param Builder<Banner> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('urutan')->orderByDesc('created_at');
    }
}
