<?php

namespace App\Enums;

enum JenisLembaga: string
{
    use HasOptions;

    case Bpd = 'bpd';
    case Lpm = 'lpm';
    case Pkk = 'pkk';
    case KarangTaruna = 'karang_taruna';
    case Linmas = 'linmas';
    case Posyandu = 'posyandu';
    case Bumdes = 'bumdes';
    case LembagaAdat = 'lembaga_adat';
    case KelompokTani = 'kelompok_tani';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Bpd => 'Badan Permusyawaratan Desa (BPD)',
            self::Lpm => 'Lembaga Pemberdayaan Masyarakat (LPM)',
            self::Pkk => 'Tim Penggerak PKK',
            self::KarangTaruna => 'Karang Taruna',
            self::Linmas => 'Perlindungan Masyarakat (Linmas)',
            self::Posyandu => 'Posyandu',
            self::Bumdes => 'BUMDes',
            self::LembagaAdat => 'Lembaga Adat',
            self::KelompokTani => 'Kelompok Tani/Nelayan',
            self::Lainnya => 'Lainnya',
        };
    }
}
