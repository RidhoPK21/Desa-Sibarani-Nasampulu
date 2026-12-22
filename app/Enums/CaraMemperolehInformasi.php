<?php

namespace App\Enums;

// cara pemohon memperoleh informasi
enum CaraMemperolehInformasi: string
{
    use HasOptions;

    case Melihat = 'melihat';
    case SalinanSoftcopy = 'salinan_softcopy';
    case SalinanHardcopy = 'salinan_hardcopy';

    public function label(): string
    {
        return match ($this) {
            self::Melihat => 'Melihat / Membaca / Mendengarkan / Mencatat',
            self::SalinanSoftcopy => 'Salinan Softcopy',
            self::SalinanHardcopy => 'Salinan Hardcopy',
        };
    }
}
