<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['berita', 'beranda'];

    protected $table = 'berita';

    // is_published/published_at/author_id di-set service (butuh permission publish)
    protected $fillable = ['judul', 'slug', 'ringkasan', 'konten', 'gambar'];

    /** @var list<string> */
    protected array $activityLogExcept = ['konten'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    // berita tampil publik hanya kalau published dan waktu tayangnya sudah lewat (mendukung jadwal tayang)
    /** @param Builder<Berita> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }
}
