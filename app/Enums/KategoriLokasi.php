<?php

namespace App\Enums;

enum KategoriLokasi: string
{
    use HasOptions;

    case KantorPemerintahan = 'kantor_pemerintahan';
    case Pendidikan = 'pendidikan';
    case Kesehatan = 'kesehatan';
    case Ibadah = 'ibadah';
    case Usaha = 'usaha';
    case Wisata = 'wisata';
    case FasilitasUmum = 'fasilitas_umum';

    public function label(): string
    {
        return match ($this) {
            self::KantorPemerintahan => 'Kantor Pemerintahan',
            self::Pendidikan => 'Pendidikan',
            self::Kesehatan => 'Fasilitas Kesehatan',
            self::Ibadah => 'Tempat Ibadah',
            self::Usaha => 'Usaha & Perdagangan',
            self::Wisata => 'Wisata',
            self::FasilitasUmum => 'Fasilitas Umum',
        };
    }
}
