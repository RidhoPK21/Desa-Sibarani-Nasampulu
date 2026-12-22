<?php

namespace App\Enums;

// status turunan dari tanggal & flag dibatalkan, tidak disimpan di db
enum StatusKegiatan: string
{
    use HasOptions;

    case AkanDatang = 'akan_datang';
    case Berlangsung = 'berlangsung';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::AkanDatang => 'Akan Datang',
            self::Berlangsung => 'Berlangsung',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }
}
