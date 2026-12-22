<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apbdes extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['apbdes', 'beranda'];

    protected $table = 'apbdes';

    // tahun/versi/is_aktif dikendalikan service (versioning), tidak bisa diisi dari request
    protected $fillable = ['keterangan'];

    protected function casts(): array
    {
        return ['tahun' => 'integer', 'versi' => 'integer', 'is_aktif' => 'boolean'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ApbdesItem::class)->orderBy('jenis')->orderBy('urutan')->orderBy('id');
    }

    /** @param Builder<Apbdes> $query */
    public function scopeAktif(Builder $query): void
    {
        $query->where('is_aktif', true);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }
}
