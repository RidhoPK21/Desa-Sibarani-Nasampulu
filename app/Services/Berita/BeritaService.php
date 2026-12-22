<?php

namespace App\Services\Berita;

use App\Models\Berita;
use App\Models\User;
use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class BeritaService
{
    private const DIR = 'berita';

    public function __construct(private readonly FileStorage $files) {}

    /** @param array{search?: ?string, status?: string} $filters */
    public function adminList(array $filters, int $perPage): LengthAwarePaginator
    {
        return Berita::query()
            ->with('author:id,name')
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where('judul', 'like', '%'.$s.'%'))
            ->when(($filters['status'] ?? null) === 'published', fn ($q) => $q->where('is_published', true))
            ->when(($filters['status'] ?? null) === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest()
            ->paginate($perPage);
    }

    public function publicList(?string $search, int $perPage): LengthAwarePaginator
    {
        return Berita::query()
            ->published()
            ->with('author:id,name')
            ->select(['id', 'judul', 'slug', 'ringkasan', 'gambar', 'is_published', 'published_at', 'author_id', 'created_at', 'updated_at'])
            ->when($search, fn ($q, $s) => $q->where('judul', 'like', '%'.$s.'%'))
            ->orderByDesc('published_at')
            ->paginate($perPage);
    }

    public function findPublished(string $slug): Berita
    {
        return Berita::query()->published()->with('author:id,name')->where('slug', $slug)->firstOrFail();
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, ?UploadedFile $gambar, User $author): Berita
    {
        $path = $gambar ? $this->files->storeImage($gambar, self::DIR) : null;

        try {
            return DB::transaction(function () use ($data, $path, $author) {
                $berita = new Berita([
                    'judul' => cleanText($data['judul']),
                    'slug' => Berita::generateUniqueSlug($data['judul']),
                    'ringkasan' => cleanText($data['ringkasan'] ?? null),
                    'konten' => cleanHtml($data['konten']) ?? '',
                    'gambar' => $path,
                ]);
                $berita->author_id = $author->getKey();
                $this->applyPublish($berita, $author, $data);
                $berita->save();

                return $berita->load('author:id,name');
            });
        } catch (Throwable $e) {
            $this->files->delete($path);
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(Berita $berita, array $data, ?UploadedFile $gambar, User $editor): Berita
    {
        $newPath = $gambar ? $this->files->storeImage($gambar, self::DIR) : null;

        try {
            return DB::transaction(function () use ($berita, $data, $newPath, $editor) {
                if (array_key_exists('judul', $data) && $data['judul'] !== $berita->judul) {
                    $berita->judul = cleanText($data['judul']);
                    $berita->slug = Berita::generateUniqueSlug($data['judul'], $berita->id);
                }
                if (array_key_exists('ringkasan', $data)) {
                    $berita->ringkasan = cleanText($data['ringkasan']);
                }
                if (array_key_exists('konten', $data)) {
                    $berita->konten = cleanHtml($data['konten']) ?? '';
                }
                if ($newPath || ! empty($data['hapus_gambar'])) {
                    $this->files->deleteAfterCommit($berita->gambar);
                    $berita->gambar = $newPath;
                }
                $this->applyPublish($berita, $editor, $data);
                $berita->save();

                return $berita->load('author:id,name');
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath);
            throw $e;
        }
    }

    /** @param array{is_published: bool, published_at?: ?string} $data */
    public function setPublished(Berita $berita, array $data): Berita
    {
        $berita->is_published = $data['is_published'];
        $berita->published_at = $data['is_published'] ? $this->publishTime($berita, $data['published_at'] ?? null) : $berita->published_at;
        $berita->save();

        return $berita->load('author:id,name');
    }

    // soft delete: gambar tetap disimpan supaya data bisa dipulihkan dari database
    public function delete(Berita $berita): void
    {
        $berita->delete();
    }

    // status tayang hanya boleh diubah user dengan permission berita.publish; tanpa itu berita baru selalu draft
    /** @param array<string, mixed> $data */
    private function applyPublish(Berita $berita, User $user, array $data): void
    {
        if (! $user->can('berita.publish')) {
            if (! $berita->exists) {
                $berita->is_published = false;
            }

            return;
        }

        if (array_key_exists('is_published', $data)) {
            $berita->is_published = (bool) $data['is_published'];
        }
        if ($berita->is_published) {
            $berita->published_at = $this->publishTime($berita, $data['published_at'] ?? null);
        }
    }

    private function publishTime(Berita $berita, ?string $requested): Carbon
    {
        if ($requested) {
            return Carbon::parse($requested);
        }

        return $berita->published_at ?? now();
    }
}
