<?php

namespace App\Services\Situs;

use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Lembaga;
use App\Models\Lokasi;
use App\Models\Potensi;
use App\Models\Produk;
use App\Models\Wisata;
use Illuminate\Support\Str;

// pencarian global konten publik; tiap jenis dibatasi beberapa hasil teratas
class PencarianService
{
    /** jenis => [model, kolom judul, kolom cari tambahan, kolom ringkasan, kolom pengenal url]; semua model memakai scope published() */
    private const SUMBER = [
        'berita' => [Berita::class, 'judul', ['ringkasan'], 'ringkasan', 'slug'],
        'kegiatan' => [Kegiatan::class, 'judul', ['lokasi'], 'lokasi', 'slug'],
        'potensi' => [Potensi::class, 'judul', ['ringkasan'], 'ringkasan', 'slug'],
        'wisata' => [Wisata::class, 'nama', ['ringkasan', 'alamat'], 'ringkasan', 'slug'],
        'produk' => [Produk::class, 'nama', ['nama_usaha'], 'nama_usaha', 'slug'],
        'lokasi' => [Lokasi::class, 'nama', ['alamat'], 'alamat', 'slug'],
        'lembaga' => [Lembaga::class, 'nama', ['singkatan', 'ringkasan'], 'ringkasan', 'slug'],
        'galeri' => [Galeri::class, 'judul', ['deskripsi'], 'deskripsi', 'slug'],
        'dokumen-ppid' => [DokumenPpid::class, 'judul', ['deskripsi'], 'deskripsi', 'id'],
    ];

    /** @return array{q: string, total: int, hasil: array<string, list<array<string, mixed>>>} */
    public function cari(string $q, int $perJenis = 5, ?array $jenis = null): array
    {
        $kata = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
        $hasil = [];
        foreach (self::SUMBER as $nama => [$model, $judul, $lain, $ringkas, $kunci]) {
            if ($jenis && ! in_array($nama, $jenis, true)) {
                continue;
            }
            $kolom = [$judul, ...$lain];
            $rows = $model::query()->published()->where(function ($w) use ($kolom, $kata) {
                foreach ($kolom as $k) {
                    $w->orWhere($k, 'like', $kata);
                }
            })->latest()->limit($perJenis)->get();

            $hasil[$nama] = $rows->map(fn ($r) => [
                'jenis' => $nama,
                'judul' => $r->{$judul},
                'ringkasan' => Str::limit(strip_tags((string) $r->{$ringkas}), 160) ?: null,
                $kunci => $r->{$kunci},
            ])->all();
        }

        return ['q' => $q, 'total' => array_sum(array_map('count', $hasil)), 'hasil' => array_filter($hasil)];
    }

    /** @return list<string> */
    public static function jenis(): array
    {
        return array_keys(self::SUMBER);
    }
}
