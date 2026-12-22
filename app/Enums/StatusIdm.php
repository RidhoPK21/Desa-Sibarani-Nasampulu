<?php

namespace App\Enums;

enum StatusIdm: string
{
    use HasOptions;

    case SangatTertinggal = 'sangat_tertinggal';
    case Tertinggal = 'tertinggal';
    case Berkembang = 'berkembang';
    case Maju = 'maju';
    case Mandiri = 'mandiri';

    public function label(): string
    {
        return match ($this) {
            self::SangatTertinggal => 'Sangat Tertinggal',
            self::Tertinggal => 'Tertinggal',
            self::Berkembang => 'Berkembang',
            self::Maju => 'Maju',
            self::Mandiri => 'Mandiri',
        };
    }

    // ambang batas resmi Kemendesa PDTT untuk klasifikasi IDM
    public static function fromSkor(float $skor): self
    {
        return match (true) {
            $skor > 0.8155 => self::Mandiri,
            $skor > 0.7072 => self::Maju,
            $skor > 0.5989 => self::Berkembang,
            $skor > 0.4907 => self::Tertinggal,
            default => self::SangatTertinggal,
        };
    }
}
