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

    public function label(): string
    {
        return match ($this) {
            self::Usia => 'Kelompok Usia',
            self::Pendidikan => 'Tingkat Pendidikan',
            self::Pekerjaan => 'Jenis Pekerjaan',
            self::Agama => 'Agama',
            self::Perkawinan => 'Status Perkawinan',
        };
    }
}
