<?php

namespace App\Services\Katalog;

use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * crud standar konten katalog (satu gambar utama, slug unik, flag is_published).
 * subclass cukup menentukan model, folder upload, field teks/html, dan filter tambahan.
 *
 * @template TModel of Model
 */
abstract class KatalogService
{
    /** @var class-string<TModel> */
    protected string $model;

    protected string $dir;

    // kolom sumber slug sekaligus kolom pencarian utama
    protected string $titleField = 'nama';

    // kolom yang difilter oleh parameter ?kategori=
    protected string $kategoriField = 'kategori';

    /** @var list<string> kolom yang ikut dicari selain titleField */
    protected array $searchFields = [];

    /** @var list<string> dibersihkan jadi teks polos */
    protected array $textFields = [];

    /** @var list<string> dibersihkan dengan whitelist html */
    protected array $htmlFields = [];

    public function __construct(protected readonly FileStorage $files) {}

    /** @param array<string, mixed> $filters */
    public function list(array $filters, int $perPage, bool $onlyPublished): LengthAwarePaginator
    {
        $query = $this->model::query()->when($onlyPublished, fn ($q) => $q->where('is_published', true));
        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($q) use ($search) {
                foreach ([$this->titleField, ...$this->searchFields] as $i => $field) {
                    $i === 0 ? $q->where($field, 'like', $search) : $q->orWhere($field, 'like', $search);
                }
            });
        }
        if (! empty($filters['kategori'])) {
            $query->where($this->kategoriField, $filters['kategori']);
        }
        $this->applyFilters($query, $filters);
        $this->applyOrder($query);

        return $query->paginate($perPage);
    }

    /** @param Builder<TModel> $query @param array<string, mixed> $filters */
    protected function applyFilters(Builder $query, array $filters): void {}

    /** @param Builder<TModel> $query */
    protected function applyOrder(Builder $query): void
    {
        $query->latest();
    }

    /** @return TModel */
    public function findPublished(string $slug): Model
    {
        return $this->model::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return TModel
     */
    public function create(array $data, ?UploadedFile $gambar): Model
    {
        $path = $gambar ? $this->files->storeImage($gambar, $this->dir) : null;

        try {
            return DB::transaction(function () use ($data, $path) {
                $item = new $this->model($this->clean($data));
                $item->slug = $this->model::generateUniqueSlug($item->{$this->titleField});
                $item->gambar = $path;
                $item->save();

                return $item;
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /**
     * @param  TModel  $item
     * @param  array<string, mixed>  $data
     * @return TModel
     */
    public function update(Model $item, array $data, ?UploadedFile $gambar): Model
    {
        $newPath = $gambar ? $this->files->storeImage($gambar, $this->dir) : null;

        try {
            return DB::transaction(function () use ($item, $data, $newPath) {
                $hapus = ! empty($data['hapus_gambar']);
                $item->fill($this->clean($data));
                if ($item->isDirty($this->titleField)) {
                    $item->slug = $this->model::generateUniqueSlug($item->{$this->titleField}, $item->getKey());
                }
                if ($newPath || $hapus) {
                    $this->files->deleteAfterCommit($item->gambar);
                    $item->gambar = $newPath;
                }
                $item->save();

                return $item;
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    /** @param TModel $item */
    public function delete(Model $item): void
    {
        $item->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function clean(array $data): array
    {
        unset($data['hapus_gambar']);
        foreach ($this->textFields as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanText($data[$field]);
            }
        }
        foreach ($this->htmlFields as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanHtml($data[$field]);
            }
        }

        return $data;
    }
}
