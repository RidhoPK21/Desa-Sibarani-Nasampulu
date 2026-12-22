<?php

namespace App\Models;

use App\Enums\JenisDokumenPpid;
use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumenPpid extends Model
{
    use FlushesPublicCache, HasFactory, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['dokumen-ppid'];

    protected $table = 'dokumen_ppid';

    // metadata file di-set service dari file yang diupload, bukan dari input
    protected $fillable = ['judul', 'jenis', 'deskripsi', 'tahun', 'tanggal_publikasi', 'is_published'];

    protected function casts(): array
    {
        return [
            'jenis' => JenisDokumenPpid::class,
            'tanggal_publikasi' => 'date',
            'tahun' => 'integer',
            'file_size' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<DokumenPpid> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }
}
