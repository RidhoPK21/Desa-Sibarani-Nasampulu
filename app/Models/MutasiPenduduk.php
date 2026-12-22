<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiPenduduk extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['infografis'];

    public const JENIS = ['lahir', 'meninggal', 'datang', 'pindah'];

    public const ANGKA = ['lahir_laki', 'lahir_perempuan', 'meninggal_laki', 'meninggal_perempuan', 'datang_laki', 'datang_perempuan', 'pindah_laki', 'pindah_perempuan'];

    protected $table = 'mutasi_penduduk';

    protected $fillable = ['tahun', 'bulan', 'dusun_id', ...self::ANGKA];

    protected function casts(): array
    {
        return array_fill_keys(['tahun', 'bulan', ...self::ANGKA], 'integer');
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }
}
