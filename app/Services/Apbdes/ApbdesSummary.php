<?php

namespace App\Services\Apbdes;

use App\Enums\BidangBelanja;
use App\Enums\JenisAnggaran;
use App\Models\Apbdes;
use App\Models\ApbdesItem;

// ringkasan anggaran dihitung dengan bcmath supaya penjumlahan uang tidak kena galat float
final class ApbdesSummary
{
    /** @return array<string, mixed> */
    public static function fromItems(Apbdes $apbdes): array
    {
        $anggaran = array_fill_keys(JenisAnggaran::values(), '0');
        $realisasi = $anggaran;
        $bidang = array_fill_keys(BidangBelanja::values(), ['anggaran' => '0', 'realisasi' => '0']);

        /** @var ApbdesItem $item */
        foreach ($apbdes->items as $item) {
            $jenis = $item->jenis->value;
            $anggaran[$jenis] = bcadd($anggaran[$jenis], (string) $item->anggaran, 2);
            $realisasi[$jenis] = bcadd($realisasi[$jenis], (string) $item->realisasi, 2);

            if ($item->jenis === JenisAnggaran::Belanja && $item->bidang) {
                $key = $item->bidang->value;
                $bidang[$key]['anggaran'] = bcadd($bidang[$key]['anggaran'], (string) $item->anggaran, 2);
                $bidang[$key]['realisasi'] = bcadd($bidang[$key]['realisasi'], (string) $item->realisasi, 2);
            }
        }

        return self::build($anggaran, $realisasi) + [
            'belanja_per_bidang' => array_map(fn (BidangBelanja $b) => [
                'bidang' => $b->value,
                'label' => $b->label(),
                'anggaran' => (float) $bidang[$b->value]['anggaran'],
                'realisasi' => (float) $bidang[$b->value]['realisasi'],
            ], BidangBelanja::cases()),
        ];
    }

    // dari kolom agregat withSum (dipakai di listing agar tidak load semua rincian)
    /** @return array<string, mixed> */
    public static function fromSums(Apbdes $apbdes): array
    {
        $anggaran = [];
        $realisasi = [];
        foreach (JenisAnggaran::values() as $jenis) {
            $anggaran[$jenis] = (string) ($apbdes->getAttribute("anggaran_{$jenis}") ?? '0');
            $realisasi[$jenis] = (string) ($apbdes->getAttribute("realisasi_{$jenis}") ?? '0');
        }

        return self::build($anggaran, $realisasi);
    }

    /**
     * @param  array<string, string>  $anggaran
     * @param  array<string, string>  $realisasi
     * @return array<string, mixed>
     */
    private static function build(array $anggaran, array $realisasi): array
    {
        $calc = function (array $v): array {
            $surplus = bcsub($v['pendapatan'], $v['belanja'], 2);
            $netto = bcsub($v['pembiayaan_penerimaan'], $v['pembiayaan_pengeluaran'], 2);

            return [
                'pendapatan' => (float) $v['pendapatan'],
                'belanja' => (float) $v['belanja'],
                'surplus_defisit' => (float) $surplus,
                'pembiayaan_penerimaan' => (float) $v['pembiayaan_penerimaan'],
                'pembiayaan_pengeluaran' => (float) $v['pembiayaan_pengeluaran'],
                'pembiayaan_netto' => (float) $netto,
                'silpa' => (float) bcadd($surplus, $netto, 2),
            ];
        };

        $a = $calc($anggaran);
        $r = $calc($realisasi);

        return [
            'anggaran' => $a,
            'realisasi' => $r,
            'persentase_realisasi' => [
                'pendapatan' => $a['pendapatan'] > 0 ? round($r['pendapatan'] / $a['pendapatan'] * 100, 2) : 0,
                'belanja' => $a['belanja'] > 0 ? round($r['belanja'] / $a['belanja'] * 100, 2) : 0,
            ],
        ];
    }
}
