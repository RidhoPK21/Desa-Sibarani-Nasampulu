<?php

namespace App\Services\Katalog;

use App\Models\Wisata;
use Illuminate\Database\Eloquent\Builder;

/** @extends KatalogService<Wisata> */
class WisataService extends KatalogService
{
    protected string $model = Wisata::class;

    protected string $dir = 'wisata';

    protected array $searchFields = ['ringkasan', 'alamat'];

    protected array $textFields = ['nama', 'ringkasan', 'alamat', 'jam_buka', 'kontak'];

    protected array $htmlFields = ['konten'];

    protected function applyFilters(Builder $query, array $filters): void
    {
        $query->when(($filters['unggulan'] ?? null) !== null, fn ($q) => $q->where('is_unggulan', (bool) $filters['unggulan']));
    }

    protected function applyOrder(Builder $query): void
    {
        $query->orderByDesc('is_unggulan')->orderBy('nama');
    }

    protected function clean(array $data): array
    {
        if (array_key_exists('fasilitas', $data)) {
            $data['fasilitas'] = collect($data['fasilitas'] ?? [])->map(fn ($f) => cleanText((string) $f))->filter()->unique()->values()->all();
        }

        return parent::clean($data);
    }
}
