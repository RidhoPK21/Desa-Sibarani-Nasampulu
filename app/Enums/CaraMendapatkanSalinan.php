<?php

namespace App\Enums;

// cara pemohon menerima salinan informasi
enum CaraMendapatkanSalinan: string
{
    use HasOptions;

    case Langsung = 'langsung';
    case Email = 'email';
    case Pos = 'pos';
    case WhatsApp = 'whatsapp';

    public function label(): string
    {
        return match ($this) {
            self::Langsung => 'Mengambil Langsung',
            self::Email => 'Email',
            self::Pos => 'Pos / Kurir',
            self::WhatsApp => 'WhatsApp',
        };
    }
}
