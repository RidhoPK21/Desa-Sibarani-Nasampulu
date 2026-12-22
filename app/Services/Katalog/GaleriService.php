<?php

namespace App\Services\Katalog;

use App\Models\Galeri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * album foto: banyak foto per album, foto pertama jadi sampul.
 *
 * @extends KatalogService<Galeri>
 */
class GaleriService extends KatalogService
{
    public const MAKS_FOTO = 60;

    protected string $model = Galeri::class;

    protected string $dir = 'galeri';

    protected string $titleField = 'judul';

    protected array $textFields = ['judul', 'deskripsi'];

    protected function applyFilters(Builder $query, array $filters): void
    {
        $query->with(['foto' => fn ($q) => $q->limit(1)])->withCount('foto');
    }

    protected function applyOrder(Builder $query): void
    {
        $query->orderByDesc('tanggal')->latest();
    }

    public function findPublished(string $slug): Model
    {
        return parent::findPublished($slug)->load('foto');
    }

    /**
     * @param  array<string, mixed>  $data  boleh berisi foto (list UploadedFile), keterangan_foto, hapus_foto
     */
    public function create(array $data, ?UploadedFile $gambar = null): Model
    {
        return $this->simpan(new Galeri, $data);
    }

    public function update(Model $item, array $data, ?UploadedFile $gambar = null): Model
    {
        return $this->simpan($item, $data);
    }

    /** @param array<string, mixed> $data */
    private function simpan(Galeri $galeri, array $data): Galeri
    {
        /** @var list<UploadedFile> $baru */
        $baru = $data['foto'] ?? [];
        $hapus = array_map('intval', $data['hapus_foto'] ?? []);
        $keterangan = $data['keterangan_foto'] ?? [];
        unset($data['foto'], $data['hapus_foto'], $data['keterangan_foto']);

        $paths = [];
        try {
            foreach ($baru as $file) {
                $paths[] = $this->files->storeImage($file, $this->dir, 1600);
            }

            return DB::transaction(function () use ($galeri, $data, $paths, $hapus, $keterangan) {
                $galeri->fill($this->clean($data));
                if (! $galeri->exists || $galeri->isDirty('judul')) {
                    $galeri->slug = Galeri::generateUniqueSlug($galeri->judul, $galeri->exists ? $galeri->getKey() : null);
                }
                $galeri->save();

                if ($hapus) {
                    $galeri->foto()->whereKey($hapus)->get()->each(function ($foto) {
                        $this->files->deleteAfterCommit($foto->path);
                        $foto->delete();
                    });
                }
                foreach ($keterangan as $id => $teks) {
                    $galeri->foto()->whereKey((int) $id)->update(['keterangan' => cleanText($teks)]);
                }
                $urutan = (int) $galeri->foto()->max('urutan');
                foreach ($paths as $path) {
                    $galeri->foto()->create(['path' => $path, 'urutan' => ++$urutan]);
                }
                abort_if($galeri->foto()->count() > self::MAKS_FOTO, 422, 'Maksimal '.self::MAKS_FOTO.' foto per album.');

                return $galeri->load('foto');
            });
        } catch (Throwable $e) {
            foreach ($paths as $path) {
                $this->files->delete($path);
            }
            throw $e;
        }
    }
}
