<?php

namespace App\Enums;

enum KelompokPerangkat: string
{
    use HasOptions;

    case Pimpinan = 'pimpinan';
    case Sekretariat = 'sekretariat';
    case PelaksanaTeknis = 'pelaksana_teknis';
    case Kewilayahan = 'kewilayahan';

    public function label(): string
    {
        return match ($this) {
            self::Pimpinan => 'Pimpinan',
            self::Sekretariat => 'Sekretariat',
            self::PelaksanaTeknis => 'Pelaksana Teknis',
            self::Kewilayahan => 'Pelaksana Kewilayahan',
        };
    }
}
