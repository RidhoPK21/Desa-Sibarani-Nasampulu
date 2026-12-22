<?php

namespace App\Services\Situs;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * statistik kunjungan website publik.
 * kunjungan = setiap page view yang dilaporkan frontend; pengunjung = unik per hari (hash ip + user agent, tanpa menyimpan ip).
 * dedupe pengunjung lewat cache (redis/database), total harian disimpan di tabel agar awet.
 */
class StatistikKunjunganService
{
    private const CACHE_RINGKASAN = 'kunjungan:ringkasan';

    public function catat(?string $ip, ?string $userAgent): void
    {
        $tanggal = now()->toDateString();
        $sidik = hash_hmac('sha256', ($ip ?? '-').'|'.($userAgent ?? '-'), (string) config('app.key'));
        // cache add bersifat atomik: hanya request pertama hari ini untuk sidik tsb yang menambah pengunjung
        $baru = Cache::add("kunjungan:uv:{$tanggal}:{$sidik}", 1, now()->endOfDay()->addHour());

        DB::table('statistik_kunjungan')->upsert(
            [['tanggal' => $tanggal, 'kunjungan' => 1, 'pengunjung' => $baru ? 1 : 0]],
            ['tanggal'],
            ['kunjungan' => DB::raw('kunjungan + 1'), 'pengunjung' => DB::raw('pengunjung + '.($baru ? 1 : 0))],
        );
    }

    /** @return array<string, mixed> */
    public function ringkasan(): array
    {
        return Cache::remember(self::CACHE_RINGKASAN, 60, function () {
            $hari = now()->startOfDay();
            $jumlah = fn ($dari, $sampai = null) => DB::table('statistik_kunjungan')
                ->where('tanggal', '>=', $dari->toDateString())
                ->when($sampai, fn ($q) => $q->where('tanggal', '<=', $sampai->toDateString()))
                ->selectRaw('COALESCE(SUM(kunjungan),0) as kunjungan, COALESCE(SUM(pengunjung),0) as pengunjung')->first();
            $format = fn ($r) => ['kunjungan' => (int) $r->kunjungan, 'pengunjung' => (int) $r->pengunjung];

            $harian = DB::table('statistik_kunjungan')->where('tanggal', '>=', $hari->copy()->subDays(29)->toDateString())
                ->orderBy('tanggal')->get()->keyBy(fn ($r) => substr((string) $r->tanggal, 0, 10));
            $grafik = [];
            for ($i = 29; $i >= 0; $i--) {
                $t = $hari->copy()->subDays($i)->toDateString();
                $grafik[] = ['tanggal' => $t, 'kunjungan' => (int) ($harian[$t]->kunjungan ?? 0), 'pengunjung' => (int) ($harian[$t]->pengunjung ?? 0)];
            }

            return [
                'hari_ini' => $format($jumlah($hari, $hari)),
                'kemarin' => $format($jumlah($hari->copy()->subDay(), $hari->copy()->subDay())),
                'minggu_ini' => $format($jumlah($hari->copy()->startOfWeek())),
                'bulan_ini' => $format($jumlah($hari->copy()->startOfMonth())),
                'total' => $format($jumlah(now()->setDate(2000, 1, 1))),
                'harian_30_hari' => $grafik,
            ];
        });
    }
}
