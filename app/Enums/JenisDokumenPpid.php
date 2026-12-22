<?php

namespace App\Enums;

// klasifikasi informasi publik sesuai UU 14/2008
enum JenisDokumenPpid: string
{
    use HasOptions;

    case Berkala = 'berkala';
    case SertaMerta = 'serta_merta';
    case SetiapSaat = 'setiap_saat';

    public function label(): string
    {
        return match ($this) {
            self::Berkala => 'Informasi Berkala',
            self::SertaMerta => 'Informasi Serta Merta',
            self::SetiapSaat => 'Informasi Setiap Saat',
        };
    }
}
