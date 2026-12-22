<?php

namespace App\Enums;

enum JenisBansos: string
{
    use HasOptions;

    case Pkh = 'pkh';
    case Bpnt = 'bpnt';
    case BltDd = 'blt_dd';
    case Pip = 'pip';
    case PbiJk = 'pbi_jk';
    case BantuanPangan = 'bantuan_pangan';
    case BansosDaerah = 'bansos_daerah';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Pkh => 'Program Keluarga Harapan (PKH)',
            self::Bpnt => 'Bantuan Pangan Non Tunai (BPNT/Sembako)',
            self::BltDd => 'BLT Dana Desa',
            self::Pip => 'Program Indonesia Pintar (PIP)',
            self::PbiJk => 'PBI Jaminan Kesehatan',
            self::BantuanPangan => 'Bantuan Pangan Beras',
            self::BansosDaerah => 'Bansos Pemerintah Daerah',
            self::Lainnya => 'Lainnya',
        };
    }
}
