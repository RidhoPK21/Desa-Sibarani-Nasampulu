<?php

namespace App\Models;

use App\Enums\JenisLembaga;
use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lembaga extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['lembaga', 'sotk'];

    protected $table = 'lembaga';

    protected $fillable = ['jenis', 'nama', 'singkatan', 'slug', 'ringkasan', 'konten', 'dasar_hukum', 'alamat', 'kontak', 'urutan', 'is_published'];

    /** @var list<string> */
    protected array $activityLogExcept = ['konten'];

    protected function casts(): array
    {
        return ['jenis' => JenisLembaga::class, 'urutan' => 'integer', 'is_published' => 'boolean'];
    }

    /** @param Builder<Lembaga> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(LembagaPengurus::class)->orderBy('urutan')->orderBy('id');
    }
}
