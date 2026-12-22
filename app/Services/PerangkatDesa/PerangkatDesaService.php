<?php

namespace App\Services\PerangkatDesa;

use App\Models\PerangkatDesa;
use App\Support\Uploads\FileStorage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class PerangkatDesaService
{
    private const DIR = 'perangkat-desa';

    public function __construct(private readonly FileStorage $files) {}

    // jumlah perangkat desa kecil & tetap, jadi tanpa pagination
    /** @return Collection<int, PerangkatDesa> */
    public function list(bool $onlyActive): Collection
    {
        return PerangkatDesa::query()->when($onlyActive, fn ($q) => $q->where('is_active', true))->with('atasan:id,jabatan')->ordered()->get();
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, ?UploadedFile $foto): PerangkatDesa
    {
        $path = $foto ? $this->files->storeImage($foto, self::DIR, 800) : null;

        try {
            return DB::transaction(function () use ($data, $path) {
                $data['urutan'] ??= (int) PerangkatDesa::query()->max('urutan') + 1;

                return PerangkatDesa::create($this->clean($data) + ['foto' => $path]);
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(PerangkatDesa $perangkat, array $data, ?UploadedFile $foto): PerangkatDesa
    {
        $newPath = $foto ? $this->files->storeImage($foto, self::DIR, 800) : null;

        try {
            return DB::transaction(function () use ($perangkat, $data, $newPath) {
                $perangkat->fill($this->clean($data));
                if ($newPath || ! empty($data['hapus_foto'])) {
                    $this->files->deleteAfterCommit($perangkat->foto);
                    $perangkat->foto = $newPath;
                }
                $perangkat->save();

                return $perangkat;
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    public function delete(PerangkatDesa $perangkat): void
    {
        DB::transaction(function () use ($perangkat) {
            $this->files->deleteAfterCommit($perangkat->foto);
            $perangkat->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        unset($data['hapus_foto']);
        foreach (['nama', 'jabatan', 'nip'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanText($data[$field]);
            }
        }

        return $data;
    }
}
