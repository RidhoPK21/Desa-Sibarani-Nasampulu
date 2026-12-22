<?php

namespace App\Services\Katalog;

use App\Enums\KategoriLokasi;
use App\Models\Lokasi;
use App\Models\Wisata;
use App\Support\Uploads\FileStorage;
use Illuminate\Database\Eloquent\Builder;

/** @extends KatalogService<Lokasi> */
class LokasiService extends KatalogService
{
    protected string $model = Lokasi::class;

    protected string $dir = 'lokasi';

    protected array $searchFields = ['alamat'];

    protected array $textFields = ['nama', 'deskripsi', 'alamat', 'telepon', 'jam_operasional'];

    protected function applyFilters(Builder $query, array $filters): void
    {
        $query->when($filters['dusun_id'] ?? null, fn ($q, $id) => $q->where('dusun_id', $id))->with('dusun:id,nama');
    }

    protected function applyOrder(Builder $query): void
    {
        $query->orderBy('kategori')->orderBy('nama');
    }

    /**
     * semua titik peta publik (lokasi + wisata bertitik koordinat) dalam satu payload ringan.
     *
     * @return array{titik: list<array<string, mixed>>, kategori: list<array{value: string, label: string, jumlah: int}>}
     */
    public function peta(?string $kategori = null): array
    {
        $lokasi = Lokasi::query()->published()->when($kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->orderBy('nama')->get(['id', 'kategori', 'nama', 'slug', 'alamat', 'latitude', 'longitude', 'telepon', 'jam_operasional', 'gambar'])
            ->map(fn (Lokasi $l) => [
                'id' => $l->id, 'tipe' => 'lokasi', 'kategori' => ['value' => $l->kategori->value, 'label' => $l->kategori->label()],
                'nama' => $l->nama, 'slug' => $l->slug, 'alamat' => $l->alamat, 'latitude' => $l->latitude, 'longitude' => $l->longitude,
                'telepon' => $l->telepon, 'jam_operasional' => $l->jam_operasional, 'gambar_url' => FileStorage::url($l->gambar),
            ]);

        $wisata = ($kategori === null || $kategori === 'wisata')
            ? Wisata::query()->published()->whereNotNull('latitude')->whereNotNull('longitude')->orderBy('nama')
                ->get(['id', 'nama', 'slug', 'alamat', 'latitude', 'longitude', 'kontak', 'jam_buka', 'gambar'])
                ->map(fn (Wisata $w) => [
                    'id' => $w->id, 'tipe' => 'wisata', 'kategori' => ['value' => 'wisata', 'label' => 'Wisata'],
                    'nama' => $w->nama, 'slug' => $w->slug, 'alamat' => $w->alamat, 'latitude' => $w->latitude, 'longitude' => $w->longitude,
                    'telepon' => $w->kontak, 'jam_operasional' => $w->jam_buka, 'gambar_url' => FileStorage::url($w->gambar),
                ])
            : collect();

        $titik = $lokasi->concat($wisata)->values();
        $jumlah = $titik->countBy(fn ($t) => $t['kategori']['value']);

        return [
            'titik' => $titik->all(),
            'kategori' => array_map(fn ($o) => $o + ['jumlah' => (int) ($jumlah[$o['value']] ?? 0)], KategoriLokasi::options()),
        ];
    }
}
