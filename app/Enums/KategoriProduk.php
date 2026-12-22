<?php

namespace App\Enums;

enum KategoriProduk: string
{
    use HasOptions;

    case Makanan = 'makanan';
    case Minuman = 'minuman';
    case Kerajinan = 'kerajinan';
    case HasilTani = 'hasil_tani';
    case HasilPerikanan = 'hasil_perikanan';
    case Fashion = 'fashion';
    case Jasa = 'jasa';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Makanan => 'Makanan',
            self::Minuman => 'Minuman',
            self::Kerajinan => 'Kerajinan',
            self::HasilTani => 'Hasil Pertanian',
            self::HasilPerikanan => 'Hasil Perikanan',
            self::Fashion => 'Fashion & Tenun',
            self::Jasa => 'Jasa',
            self::Lainnya => 'Lainnya',
        };
    }
}
