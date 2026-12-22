<?php

namespace App\Enums;

// kategori pengaduan warga
enum KategoriPengaduan: string
{
    use HasOptions;

    case Umum = 'umum';
    case Sosial = 'sosial';
    case Keamanan = 'keamanan';
    case Kesehatan = 'kesehatan';
    case Kebersihan = 'kebersihan';
    case Infrastruktur = 'infrastruktur';
    case Pelayanan = 'pelayanan';
    case Permintaan = 'permintaan';

    public function label(): string
    {
        return match ($this) {
            self::Umum => 'Umum',
            self::Sosial => 'Sosial',
            self::Keamanan => 'Keamanan dan Ketertiban',
            self::Kesehatan => 'Kesehatan',
            self::Kebersihan => 'Kebersihan dan Lingkungan',
            self::Infrastruktur => 'Infrastruktur',
            self::Pelayanan => 'Pelayanan Administrasi',
            self::Permintaan => 'Permintaan',
        };
    }
}
