<?php

namespace App\Support;

use App\Enums\StatusPengaduan;
use App\Enums\StatusPermohonanInformasi;
use App\Models\Pengaduan;
use App\Models\PermohonanInformasi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

// utilitas layanan warga: nomor tiket, normalisasi telepon, hitung hari kerja
final class Layanan
{
    /**
     * jumlah item yang menunggu tindak lanjut, untuk badge sidebar (cache singkat).
     *
     * @return array{pengaduan: int, permohonan-informasi: int}
     */
    public static function antrean(bool $fresh = false): array
    {
        $hitung = fn () => [
            'pengaduan' => Pengaduan::query()->where('status', StatusPengaduan::Baru)->count(),
            'permohonan-informasi' => PermohonanInformasi::query()->whereIn('status', [StatusPermohonanInformasi::Diterima, StatusPermohonanInformasi::Diproses])->count(),
        ];

        return $fresh ? $hitung() : once(fn () => Cache::remember('cms:antrean-layanan', 60, $hitung));
    }

    // ADU-20261222-K7Q2MX: tanggal + 6 karakter acak tanpa huruf/angka yang mirip (0/O, 1/I)
    public static function nomor(string $prefix, callable $exists): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $random = '';
            for ($i = 0; $i < 6; $i++) {
                $random .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $nomor = $prefix.'-'.now()->format('Ymd').'-'.$random;
        } while ($exists($nomor));

        return $nomor;
    }

    // +62 812-3456 / 62812... / 0812... -> 0812...
    public static function normalisasiTelepon(?string $telepon): string
    {
        $digits = preg_replace('/\D+/', '', (string) $telepon) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }

    public static function samarkanTelepon(string $telepon): string
    {
        return strlen($telepon) > 6 ? substr($telepon, 0, 4).str_repeat('*', strlen($telepon) - 7).substr($telepon, -3) : $telepon;
    }

    public static function samarkanNama(string $nama): string
    {
        return collect(preg_split('/\s+/', trim($nama)))->map(fn ($w) => Str::substr($w, 0, 1).str_repeat('*', max(1, Str::length($w) - 1)))->implode(' ');
    }

    // tambah n hari kerja (senin-jumat) dari tanggal mulai
    public static function tambahHariKerja(Carbon $mulai, int $hari): Carbon
    {
        $tanggal = $mulai->copy()->startOfDay();
        while ($hari > 0) {
            $tanggal->addDay();
            if (! $tanggal->isWeekend()) {
                $hari--;
            }
        }

        return $tanggal;
    }
}
