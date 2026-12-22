<?php

namespace App\Enums;

enum JenisAnggaran: string
{
    use HasOptions;

    case Pendapatan = 'pendapatan';
    case Belanja = 'belanja';
    case PembiayaanPenerimaan = 'pembiayaan_penerimaan';
    case PembiayaanPengeluaran = 'pembiayaan_pengeluaran';

    public function label(): string
    {
        return match ($this) {
            self::Pendapatan => 'Pendapatan',
            self::Belanja => 'Belanja',
            self::PembiayaanPenerimaan => 'Penerimaan Pembiayaan',
            self::PembiayaanPengeluaran => 'Pengeluaran Pembiayaan',
        };
    }
}
