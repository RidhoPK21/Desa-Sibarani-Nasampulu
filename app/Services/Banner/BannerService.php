<?php

namespace App\Services\Banner;

use App\Models\Banner;
use App\Support\Uploads\FileStorage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class BannerService
{
    private const DIR = 'banner';

    public function __construct(private readonly FileStorage $files) {}

    // jumlah banner kecil (slider beranda), jadi tanpa pagination
    /** @return Collection<int, Banner> */
    public function list(bool $onlyActive): Collection
    {
        return Banner::query()->when($onlyActive, fn ($q) => $q->where('is_active', true))->ordered()->get();
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, UploadedFile $gambar): Banner
    {
        $path = $this->files->storeImage($gambar, self::DIR);

        try {
            return DB::transaction(function () use ($data, $path) {
                $data['urutan'] ??= (int) Banner::query()->max('urutan') + 1;

                return Banner::create($this->clean($data) + ['gambar' => $path]);
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(Banner $banner, array $data, ?UploadedFile $gambar): Banner
    {
        $newPath = $gambar ? $this->files->storeImage($gambar, self::DIR) : null;

        try {
            return DB::transaction(function () use ($banner, $data, $newPath) {
                $banner->fill($this->clean($data));
                if ($newPath) {
                    $this->files->deleteAfterCommit($banner->gambar);
                    $banner->gambar = $newPath;
                }
                $banner->save();

                return $banner;
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    public function delete(Banner $banner): void
    {
        DB::transaction(function () use ($banner) {
            $this->files->deleteAfterCommit($banner->gambar);
            $banner->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        foreach (['judul', 'deskripsi'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanText($data[$field]);
            }
        }

        return $data;
    }
}
