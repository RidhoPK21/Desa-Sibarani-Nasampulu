<?php

namespace App\Enums;

enum KategoriPotensi: string
{
    use HasOptions;

    case Pertanian = 'pertanian';
    case Perkebunan = 'perkebunan';
    case Perikanan = 'perikanan';
    case Peternakan = 'peternakan';
    case Pariwisata = 'pariwisata';
    case Kerajinan = 'kerajinan';
    case SumberDayaAlam = 'sumber_daya_alam';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Pertanian => 'Pertanian',
            self::Perkebunan => 'Perkebunan',
            self::Perikanan => 'Perikanan',
            self::Peternakan => 'Peternakan',
            self::Pariwisata => 'Pariwisata',
            self::Kerajinan => 'Kerajinan & Budaya',
            self::SumberDayaAlam => 'Sumber Daya Alam',
            self::Lainnya => 'Lainnya',
        };
    }
}
