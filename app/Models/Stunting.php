<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stunting extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['infografis'];

    public const ANGKA = ['jumlah_balita', 'balita_stunting', 'balita_wasting', 'balita_underweight', 'jumlah_baduta', 'ibu_hamil', 'ibu_hamil_kek', 'keluarga_berisiko'];

    protected $table = 'stunting';

    protected $fillable = ['tahun', 'dusun_id', ...self::ANGKA, 'keterangan'];

    protected function casts(): array
    {
        return array_fill_keys(['tahun', ...self::ANGKA], 'integer');
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }

    // prevalensi stunting (%) = balita stunting / balita diukur
    public static function prevalensi(int $stunting, int $balita): ?float
    {
        return $balita > 0 ? round($stunting / $balita * 100, 2) : null;
    }
}
