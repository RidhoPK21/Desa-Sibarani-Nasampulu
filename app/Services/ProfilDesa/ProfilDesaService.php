<?php

namespace App\Services\ProfilDesa;

use App\Models\ProfilDesa;
use App\Models\User;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProfilDesaService
{
    private const DIR = 'profil';

    private const HTML_FIELDS = ['sejarah', 'misi', 'kata_sambutan'];

    public function __construct(private readonly FileStorage $files) {}

    public function get(): ProfilDesa
    {
        return ProfilDesa::current();
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $images  field gambar => file
     */
    public function update(array $data, array $images, User $editor): ProfilDesa
    {
        $stored = [];
        try {
            foreach (array_filter($images) as $field => $file) {
                $stored[$field] = $this->files->storeImage($file, self::DIR);
            }

            return DB::transaction(function () use ($data, $stored, $editor) {
                $profil = ProfilDesa::current();
                $profil->fill($this->clean($data));

                // gambar lama dihapus jika diganti atau diminta dihapus
                $removed = array_flip($data['hapus_gambar'] ?? []);
                foreach (ProfilDesa::IMAGE_FIELDS as $field) {
                    if (isset($stored[$field]) || isset($removed[$field])) {
                        $this->files->deleteAfterCommit($profil->{$field});
                        $profil->{$field} = $stored[$field] ?? null;
                    }
                }
                $profil->updated_by = $editor->getKey();
                $profil->save();

                return $profil;
            });
        } catch (Throwable $e) {
            array_map(fn ($path) => $this->files->delete($path), $stored);
            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        unset($data['hapus_gambar']);
        foreach ($data as $field => $value) {
            if (is_string($value) || $value === null) {
                $data[$field] = in_array($field, self::HTML_FIELDS, true) ? cleanHtml($value) : cleanText($value);
            }
        }
        if (array_key_exists('media_sosial', $data)) {
            $data['media_sosial'] = array_filter($data['media_sosial'] ?? [], fn ($url) => filled($url));
        }

        return $data;
    }
}
