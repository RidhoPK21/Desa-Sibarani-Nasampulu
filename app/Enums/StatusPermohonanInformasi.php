<?php

namespace App\Enums;

// status permohonan informasi publik (Perki KIP 1/2021)
enum StatusPermohonanInformasi: string
{
    use HasOptions;

    case Diterima = 'diterima';
    case Diproses = 'diproses';
    case Dikabulkan = 'dikabulkan';
    case DikabulkanSebagian = 'dikabulkan_sebagian';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diterima => 'Diterima',
            self::Diproses => 'Sedang Diproses',
            self::Dikabulkan => 'Dikabulkan',
            self::DikabulkanSebagian => 'Dikabulkan Sebagian',
            self::Ditolak => 'Ditolak',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Dikabulkan, self::DikabulkanSebagian, self::Ditolak], true);
    }
}
