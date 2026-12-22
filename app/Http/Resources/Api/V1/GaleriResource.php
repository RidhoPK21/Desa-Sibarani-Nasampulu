<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Galeri;
use App\Models\GaleriFoto;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Galeri',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'judul', type: 'string', example: 'Festival Danau Toba 2026'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true),
        new OA\Property(property: 'tanggal', type: 'string', format: 'date'),
        new OA\Property(property: 'sampul_url', type: 'string', nullable: true),
        new OA\Property(property: 'jumlah_foto', type: 'integer', example: 12),
        new OA\Property(property: 'foto', description: 'Hanya pada detail', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'url', type: 'string'), new OA\Property(property: 'keterangan', type: 'string', nullable: true),
        ])),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Galeri */
class GaleriResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $detail = ! $request->routeIs('*.index', 'public.beranda');

        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'tanggal' => $this->tanggal?->toDateString(),
            'sampul_url' => $this->relationLoaded('foto') ? FileStorage::url($this->foto->first()?->path) : null,
            'jumlah_foto' => $this->foto_count ?? ($this->relationLoaded('foto') ? $this->foto->count() : 0),
            'foto' => $this->when($detail && $this->relationLoaded('foto'), fn () => $this->foto->map(fn (GaleriFoto $f) => [
                'id' => $f->id, 'url' => FileStorage::url($f->path), 'keterangan' => $f->keterangan,
            ])->all()),
            'is_published' => $this->is_published,
        ];
    }
}
