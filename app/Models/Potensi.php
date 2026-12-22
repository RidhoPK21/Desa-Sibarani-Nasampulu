<?php

namespace App\Models;

use App\Enums\KategoriPotensi;
use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Potensi extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['potensi', 'beranda'];

    protected $table = 'potensi';

    protected $fillable = ['kategori', 'judul', 'slug', 'ringkasan', 'konten', 'urutan', 'is_published'];

    /** @var list<string> */
    protected array $activityLogExcept = ['konten'];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriPotensi::class,
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Potensi> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
