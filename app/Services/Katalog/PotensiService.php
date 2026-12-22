<?php

namespace App\Services\Katalog;

use App\Models\Potensi;
use Illuminate\Database\Eloquent\Builder;

/** @extends KatalogService<Potensi> */
class PotensiService extends KatalogService
{
    protected string $model = Potensi::class;

    protected string $dir = 'potensi';

    protected string $titleField = 'judul';

    protected array $searchFields = ['ringkasan'];

    protected array $textFields = ['judul', 'ringkasan'];

    protected array $htmlFields = ['konten'];

    protected function applyOrder(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('judul');
    }
}
