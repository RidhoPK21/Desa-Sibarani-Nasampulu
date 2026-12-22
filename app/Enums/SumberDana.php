<?php

namespace App\Enums;

enum SumberDana: string
{
    use HasOptions;

    case Apbn = 'apbn';
    case ApbdProvinsi = 'apbd_provinsi';
    case ApbdKabupaten = 'apbd_kabupaten';
    case DanaDesa = 'dana_desa';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Apbn => 'APBN',
            self::ApbdProvinsi => 'APBD Provinsi',
            self::ApbdKabupaten => 'APBD Kabupaten',
            self::DanaDesa => 'Dana Desa',
            self::Lainnya => 'Lainnya',
        };
    }
}
