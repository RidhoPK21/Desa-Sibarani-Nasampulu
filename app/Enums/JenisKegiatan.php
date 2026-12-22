<?php

namespace App\Enums;

enum JenisKegiatan: string
{
    use HasOptions;

    case KegiatanKerja = 'kegiatan_kerja';
    case ProgramKerja = 'program_kerja';
    case BantuanSosial = 'bantuan_sosial';

    public function label(): string
    {
        return match ($this) {
            self::KegiatanKerja => 'Kegiatan Kerja',
            self::ProgramKerja => 'Program Kerja',
            self::BantuanSosial => 'Bantuan Sosial',
        };
    }
}
