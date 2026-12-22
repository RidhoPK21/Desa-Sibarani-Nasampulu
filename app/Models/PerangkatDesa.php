<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PerangkatDesa extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['perangkat-desa'];

    protected $table = 'perangkat_desa';

    protected $fillable = ['nama', 'jabatan', 'nip', 'foto', 'urutan', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'urutan' => 'integer'];
    }

    /** @param Builder<PerangkatDesa> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('nama');
    }
}
