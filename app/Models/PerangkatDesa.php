<?php

namespace App\Models;

use App\Enums\KelompokPerangkat;
use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerangkatDesa extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['perangkat-desa', 'sotk'];

    protected $table = 'perangkat_desa';

    protected $fillable = ['nama', 'jabatan', 'kelompok', 'atasan_id', 'nip', 'foto', 'urutan', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'urutan' => 'integer', 'kelompok' => KelompokPerangkat::class];
    }

    /** @param Builder<PerangkatDesa> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('nama');
    }

    public function atasan(): BelongsTo
    {
        return $this->belongsTo(self::class, 'atasan_id');
    }

    public function bawahan(): HasMany
    {
        return $this->hasMany(self::class, 'atasan_id');
    }

    // id perangkat ini beserta seluruh turunannya; dipakai mencegah siklus atasan
    /** @return list<string> */
    public function idTurunan(): array
    {
        $ids = [$this->id];
        $antrian = [$this->id];
        while ($antrian) {
            $anak = self::query()->whereIn('atasan_id', $antrian)->pluck('id')->all();
            $antrian = array_values(array_diff($anak, $ids));
            $ids = array_merge($ids, $antrian);
        }

        return $ids;
    }
}
