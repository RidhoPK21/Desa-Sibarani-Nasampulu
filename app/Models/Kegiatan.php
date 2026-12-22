<?php

namespace App\Models;

use App\Enums\JenisKegiatan;
use App\Enums\StatusKegiatan;
use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['kegiatan', 'beranda'];

    protected $table = 'kegiatan';

    protected $fillable = ['jenis', 'judul', 'slug', 'deskripsi', 'lokasi', 'gambar', 'tanggal_mulai', 'tanggal_selesai', 'dibatalkan', 'is_published'];

    /** @var list<string> */
    protected array $activityLogExcept = ['deskripsi'];

    protected function casts(): array
    {
        return [
            'jenis' => JenisKegiatan::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'dibatalkan' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    // status dihitung dari tanggal hari ini supaya tidak pernah basi
    protected function status(): Attribute
    {
        return Attribute::get(function (): StatusKegiatan {
            if ($this->dibatalkan) {
                return StatusKegiatan::Dibatalkan;
            }
            $today = now()->startOfDay();
            $end = $this->tanggal_selesai ?? $this->tanggal_mulai;

            return match (true) {
                $this->tanggal_mulai->gt($today) => StatusKegiatan::AkanDatang,
                $end->lt($today) => StatusKegiatan::Selesai,
                default => StatusKegiatan::Berlangsung,
            };
        });
    }

    /** @param Builder<Kegiatan> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    // padanan query dari accessor status
    /** @param Builder<Kegiatan> $query */
    public function scopeStatus(Builder $query, StatusKegiatan $status): void
    {
        $today = now()->toDateString();

        match ($status) {
            StatusKegiatan::Dibatalkan => $query->where('dibatalkan', true),
            StatusKegiatan::AkanDatang => $query->where('dibatalkan', false)->whereDate('tanggal_mulai', '>', $today),
            StatusKegiatan::Selesai => $query->where('dibatalkan', false)->whereRaw('COALESCE(tanggal_selesai, tanggal_mulai) < ?', [$today]),
            StatusKegiatan::Berlangsung => $query->where('dibatalkan', false)->whereDate('tanggal_mulai', '<=', $today)
                ->whereRaw('COALESCE(tanggal_selesai, tanggal_mulai) >= ?', [$today]),
        };
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }
}
