<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Potensi;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Potensi',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'kategori', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'judul', type: 'string', example: 'Budidaya Ikan Mujair'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'ringkasan', type: 'string', nullable: true),
        new OA\Property(property: 'konten', description: 'Hanya pada detail', type: 'string', nullable: true),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true),
        new OA\Property(property: 'urutan', type: 'integer'),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Potensi */
class PotensiResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kategori' => ['value' => $this->kategori->value, 'label' => $this->kategori->label()],
            'judul' => $this->judul,
            'slug' => $this->slug,
            'ringkasan' => $this->ringkasan,
            'konten' => $this->when(! $request->routeIs('*.index', 'public.beranda'), fn () => $this->konten),
            'gambar_url' => FileStorage::url($this->gambar),
            'urutan' => $this->urutan,
            'is_published' => $this->is_published,
        ];
    }
}
