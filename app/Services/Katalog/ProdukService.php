<?php

namespace App\Services\Katalog;

use App\Models\Produk;
use App\Support\Layanan;
use Illuminate\Database\Eloquent\Builder;

/** @extends KatalogService<Produk> */
class ProdukService extends KatalogService
{
    protected string $model = Produk::class;

    protected string $dir = 'produk';

    protected array $searchFields = ['nama_usaha'];

    protected array $textFields = ['nama', 'satuan', 'nama_usaha', 'pemilik', 'alamat'];

    protected array $htmlFields = ['deskripsi'];

    protected function applyFilters(Builder $query, array $filters): void
    {
        $query->when(($filters['tersedia'] ?? null) !== null, fn ($q) => $q->where('is_tersedia', (bool) $filters['tersedia']));
    }

    protected function applyOrder(Builder $query): void
    {
        $query->orderByDesc('is_tersedia')->latest();
    }

    protected function clean(array $data): array
    {
        if (! empty($data['whatsapp'])) {
            $data['whatsapp'] = Layanan::normalisasiTelepon($data['whatsapp']);
        }

        return parent::clean($data);
    }
}
