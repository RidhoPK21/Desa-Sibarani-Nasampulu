<?php

namespace App\Support;

// 18 tujuan SDGs Desa (Permendesa PDTT 21/2020); skor 0–100 per tujuan per tahun
final class SdgsDesa
{
    public const TUJUAN = [
        1 => 'Desa Tanpa Kemiskinan',
        2 => 'Desa Tanpa Kelaparan',
        3 => 'Desa Sehat dan Sejahtera',
        4 => 'Pendidikan Desa Berkualitas',
        5 => 'Keterlibatan Perempuan Desa',
        6 => 'Desa Layak Air Bersih dan Sanitasi',
        7 => 'Desa Berenergi Bersih dan Terbarukan',
        8 => 'Pertumbuhan Ekonomi Desa Merata',
        9 => 'Infrastruktur dan Inovasi Desa Sesuai Kebutuhan',
        10 => 'Desa Tanpa Kesenjangan',
        11 => 'Kawasan Permukiman Desa Aman dan Nyaman',
        12 => 'Konsumsi dan Produksi Desa Sadar Lingkungan',
        13 => 'Desa Tanggap Perubahan Iklim',
        14 => 'Desa Peduli Lingkungan Laut',
        15 => 'Desa Peduli Lingkungan Darat',
        16 => 'Desa Damai Berkeadilan',
        17 => 'Kemitraan untuk Pembangunan Desa',
        18 => 'Kelembagaan Desa Dinamis dan Budaya Desa Adaptif',
    ];

    public static function nama(int $tujuan): string
    {
        return self::TUJUAN[$tujuan] ?? 'Tujuan '.$tujuan;
    }
}
