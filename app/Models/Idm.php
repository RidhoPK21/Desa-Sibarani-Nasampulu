<?php

namespace App\Models;

use App\Enums\StatusIdm;
use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Idm extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['idm', 'beranda'];

    protected $table = 'idm';

    protected $fillable = ['tahun', 'skor_iks', 'skor_ike', 'skor_ikl', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'skor_iks' => 'decimal:4',
            'skor_ike' => 'decimal:4',
            'skor_ikl' => 'decimal:4',
            'skor_idm' => 'decimal:4',
            'status' => StatusIdm::class,
        ];
    }

    // skor IDM = rata-rata IKS, IKE, IKL; status mengikuti ambang resmi. Dihitung ulang setiap simpan agar selalu konsisten
    protected static function booted(): void
    {
        static::saving(function (Idm $idm) {
            $skor = round(((float) $idm->skor_iks + (float) $idm->skor_ike + (float) $idm->skor_ikl) / 3, 4);
            $idm->skor_idm = $skor;
            $idm->status = StatusIdm::fromSkor($skor);
        });
    }
}
