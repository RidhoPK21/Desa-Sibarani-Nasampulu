<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wisata extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['wisata', 'peta', 'beranda'];

    protected $table = 'wisata';

    protected $fillable = ['nama', 'slug', 'ringkasan', 'konten', 'alamat', 'latitude', 'longitude', 'harga_tiket', 'jam_buka', 'fasilitas', 'kontak', 'is_unggulan', 'is_published'];

    /** @var list<string> */
    protected array $activityLogExcept = ['konten'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'harga_tiket' => 'integer',
            'fasilitas' => 'array',
            'is_unggulan' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Wisata> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
