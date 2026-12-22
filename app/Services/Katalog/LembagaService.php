<?php

namespace App\Services\Katalog;

use App\Models\Lembaga;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * lembaga kemasyarakatan desa beserta susunan pengurus (diganti utuh setiap simpan bila dikirim).
 *
 * @extends KatalogService<Lembaga>
 */
class LembagaService extends KatalogService
{
    protected string $model = Lembaga::class;

    protected string $dir = 'lembaga';

    protected string $kategoriField = 'jenis';

    protected array $searchFields = ['singkatan', 'ringkasan'];

    protected array $textFields = ['nama', 'singkatan', 'ringkasan', 'dasar_hukum', 'alamat', 'kontak'];

    protected array $htmlFields = ['konten'];

    protected function applyFilters(Builder $query, array $filters): void
    {
        $query->withCount('pengurus');
    }

    protected function applyOrder(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('nama');
    }

    public function findPublished(string $slug): Model
    {
        return parent::findPublished($slug)->load('pengurus');
    }

    public function create(array $data, ?UploadedFile $gambar): Model
    {
        $pengurus = $data['pengurus'] ?? null;
        unset($data['pengurus']);

        return DB::transaction(fn () => $this->syncPengurus(parent::create($data, $gambar), $pengurus));
    }

    public function update(Model $item, array $data, ?UploadedFile $gambar): Model
    {
        $pengurus = array_key_exists('pengurus', $data) ? ($data['pengurus'] ?? []) : null;
        unset($data['pengurus']);

        return DB::transaction(fn () => $this->syncPengurus(parent::update($item, $data, $gambar), $pengurus));
    }

    /** @param list<array{nama: string, jabatan: string}>|null $rows null = tidak diubah */
    private function syncPengurus(Lembaga $lembaga, ?array $rows): Lembaga
    {
        if ($rows !== null) {
            $lembaga->pengurus()->delete();
            $lembaga->pengurus()->createMany(array_map(fn ($r, $i) => [
                'nama' => cleanText($r['nama']), 'jabatan' => cleanText($r['jabatan']), 'urutan' => $i + 1,
            ], array_values($rows), array_keys(array_values($rows))));
            $lembaga->touch();
        }

        return $lembaga->load('pengurus');
    }
}
