<?php

namespace App\Services\DokumenPpid;

use App\Models\DokumenPpid;
use App\Models\User;
use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class DokumenPpidService
{
    private const DIR = 'dokumen-ppid';

    public function __construct(private readonly FileStorage $files) {}

    /** @param array{search: ?string, jenis: ?string, tahun: ?int} $filters */
    public function list(array $filters, int $perPage, bool $onlyPublished): LengthAwarePaginator
    {
        return DokumenPpid::query()
            ->when($onlyPublished, fn ($q) => $q->published())
            ->when($filters['search'], fn ($q, $s) => $q->where('judul', 'like', '%'.$s.'%'))
            ->when($filters['jenis'], fn ($q, $j) => $q->where('jenis', $j))
            ->when($filters['tahun'], fn ($q, $t) => $q->where('tahun', $t))
            ->orderByDesc('tanggal_publikasi')->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findPublished(string $id): DokumenPpid
    {
        return DokumenPpid::query()->published()->findOrFail($id);
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, UploadedFile $file, User $author): DokumenPpid
    {
        $path = $this->files->storeDocument($file, self::DIR);

        try {
            return DB::transaction(function () use ($data, $file, $path, $author) {
                $dokumen = new DokumenPpid($this->clean($data) + ['tanggal_publikasi' => now()->toDateString()]);
                $this->fillFile($dokumen, $file, $path);
                $dokumen->author_id = $author->getKey();
                $dokumen->save();

                return $dokumen;
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(DokumenPpid $dokumen, array $data, ?UploadedFile $file): DokumenPpid
    {
        $newPath = $file ? $this->files->storeDocument($file, self::DIR) : null;

        try {
            return DB::transaction(function () use ($dokumen, $data, $file, $newPath) {
                $dokumen->fill($this->clean($data));
                if ($file && $newPath) {
                    $this->files->deleteAfterCommit($dokumen->file_path);
                    $this->fillFile($dokumen, $file, $newPath);
                }
                $dokumen->save();

                return $dokumen;
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    // soft delete: file disimpan supaya data bisa dipulihkan
    public function delete(DokumenPpid $dokumen): void
    {
        $dokumen->delete();
    }

    // nama file asli disanitasi (hanya karakter aman) dan hanya dipakai sebagai nama tampilan/unduhan
    private function fillFile(DokumenPpid $dokumen, UploadedFile $file, string $path): void
    {
        $base = (string) preg_replace('/[^\pL\pN\s._-]/u', '', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $base = trim(Str::limit($base, 150, '')) ?: 'dokumen';

        $dokumen->file_path = $path;
        $dokumen->file_name = $base.'.'.pathinfo($path, PATHINFO_EXTENSION);
        $dokumen->file_mime = (string) $file->getMimeType();
        $dokumen->file_size = (int) $file->getSize();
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
        if (array_key_exists('tanggal_publikasi', $data) && ! $data['tanggal_publikasi']) {
            unset($data['tanggal_publikasi']);
        }

        return $data;
    }
}
