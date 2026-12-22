<?php

namespace App\Enums;

// 5 bidang belanja desa (Permendagri 20/2018)
enum BidangBelanja: string
{
    use HasOptions;

    case Pemerintahan = 'penyelenggaraan_pemerintahan';
    case Pembangunan = 'pelaksanaan_pembangunan';
    case Pembinaan = 'pembinaan_kemasyarakatan';
    case Pemberdayaan = 'pemberdayaan_masyarakat';
    case Bencana = 'penanggulangan_bencana';

    public function label(): string
    {
        return match ($this) {
            self::Pemerintahan => 'Penyelenggaraan Pemerintahan Desa',
            self::Pembangunan => 'Pelaksanaan Pembangunan Desa',
            self::Pembinaan => 'Pembinaan Kemasyarakatan',
            self::Pemberdayaan => 'Pemberdayaan Masyarakat',
            self::Bencana => 'Penanggulangan Bencana, Darurat & Mendesak',
        };
    }
}
