<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisLembaga;
use App\Enums\KategoriLokasi;
use App\Enums\KategoriPotensi;
use App\Enums\KategoriProduk;
use App\Http\Requests\Api\V1\ListRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// listing katalog (lokasi, potensi, wisata, produk, galeri) admin & publik; enum kategori dipilih dari nama route
class KatalogListRequest extends ListRequest
{
    protected array $booleanFields = ['unggulan', 'tersedia'];

    private const KATEGORI = ['lokasi' => KategoriLokasi::class, 'peta' => KategoriLokasi::class, 'potensi' => KategoriPotensi::class, 'produk' => KategoriProduk::class, 'lembaga' => JenisLembaga::class];

    protected function filterRules(): array
    {
        $route = (string) $this->route()?->getName();
        $enum = collect(self::KATEGORI)->first(fn ($e, $modul) => Str::contains($route, ".{$modul}."));

        return [
            'kategori' => $enum ? ['sometimes', Rule::enum($enum)] : ['prohibited'],
            'dusun_id' => ['sometimes', 'uuid'],
            'unggulan' => ['sometimes', 'boolean'],
            'tersedia' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array{search: ?string, kategori: ?string, dusun_id: ?string, unggulan: ?bool, tersedia: ?bool} */
    public function filters(): array
    {
        return [
            'search' => $this->search(),
            'kategori' => $this->validated('kategori'),
            'dusun_id' => $this->validated('dusun_id'),
            'unggulan' => $this->validated('unggulan'),
            'tersedia' => $this->validated('tersedia'),
        ];
    }
}
