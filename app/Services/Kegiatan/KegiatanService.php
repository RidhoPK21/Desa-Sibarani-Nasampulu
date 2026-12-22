<?php

namespace App\Services\Kegiatan;

use App\Enums\StatusKegiatan;
use App\Models\Kegiatan;
use App\Models\User;
use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class KegiatanService
{
    private const DIR = 'kegiatan';

    public function __construct(private readonly FileStorage $files) {}

    /** @param array{search: ?string, jenis: ?string, status: ?string} $filters */
    public function list(array $filters, int $perPage, bool $onlyPublished): LengthAwarePaginator
    {
        return Kegiatan::query()
            ->when($onlyPublished, fn ($q) => $q->published())
            ->when($filters['search'], fn ($q, $s) => $q->where('judul', 'like', '%'.$s.'%'))
            ->when($filters['jenis'], fn ($q, $j) => $q->where('jenis', $j))
            ->when($filters['status'], fn ($q, $s) => $q->status(StatusKegiatan::from($s)))
            ->orderByDesc('tanggal_mulai')
            ->paginate($perPage);
    }

    // kegiatan publik yang belum selesai, urut paling dekat
    /** @return Collection<int, Kegiatan> */
    public function upcoming(int $limit): Collection
    {
        return Kegiatan::query()->published()->where('dibatalkan', false)
            ->whereRaw('COALESCE(tanggal_selesai, tanggal_mulai) >= ?', [now()->toDateString()])
            ->orderBy('tanggal_mulai')->limit($limit)->get();
    }

    public function findPublished(string $slug): Kegiatan
    {
        return Kegiatan::query()->published()->where('slug', $slug)->firstOrFail();
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, ?UploadedFile $gambar, User $author): Kegiatan
    {
        $path = $gambar ? $this->files->storeImage($gambar, self::DIR) : null;

        try {
            return DB::transaction(function () use ($data, $path, $author) {
                $kegiatan = new Kegiatan($this->clean($data) + ['slug' => Kegiatan::generateUniqueSlug($data['judul']), 'gambar' => $path]);
                $kegiatan->author_id = $author->getKey();
                $kegiatan->save();

                return $kegiatan;
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(Kegiatan $kegiatan, array $data, ?UploadedFile $gambar): Kegiatan
    {
        $newPath = $gambar ? $this->files->storeImage($gambar, self::DIR) : null;

        try {
            return DB::transaction(function () use ($kegiatan, $data, $newPath) {
                $kegiatan->fill($this->clean($data));
                if ($kegiatan->isDirty('judul')) {
                    $kegiatan->slug = Kegiatan::generateUniqueSlug($kegiatan->judul, $kegiatan->id);
                }
                if ($newPath || ! empty($data['hapus_gambar'])) {
                    $this->files->deleteAfterCommit($kegiatan->gambar);
                    $kegiatan->gambar = $newPath;
                }
                $kegiatan->save();

                return $kegiatan;
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    public function delete(Kegiatan $kegiatan): void
    {
        $kegiatan->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        unset($data['hapus_gambar']);
        foreach (['judul', 'lokasi'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanText($data[$field]);
            }
        }
        if (array_key_exists('deskripsi', $data)) {
            $data['deskripsi'] = cleanHtml($data['deskripsi']);
        }

        return $data;
    }
}
