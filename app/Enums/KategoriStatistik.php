<?php

namespace App\Enums;

enum KategoriStatistik: string
{
    use HasOptions;

    case Usia = 'usia';
    case Pendidikan = 'pendidikan';
    case Pekerjaan = 'pekerjaan';
    case Agama = 'agama';
    case Perkawinan = 'perkawinan';
    case GolonganDarah = 'golongan_darah';
    case Kewarganegaraan = 'kewarganegaraan';

    public function label(): string
    {
        return match ($this) {
            self::Usia => 'Kelompok Usia',
            self::Pendidikan => 'Tingkat Pendidikan',
            self::Pekerjaan => 'Jenis Pekerjaan',
            self::Agama => 'Agama',
            self::Perkawinan => 'Status Perkawinan',
            self::GolonganDarah => 'Golongan Darah',
            self::Kewarganegaraan => 'Kewarganegaraan',
        };
    }
}
