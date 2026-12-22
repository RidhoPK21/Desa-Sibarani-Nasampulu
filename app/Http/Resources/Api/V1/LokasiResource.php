<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Lokasi;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Lokasi',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'kategori', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'nama', type: 'string', example: 'SD Negeri 173 Sibarani'),
        new OA\Property(property: 'slug', type: 'string', example: 'sd-negeri-173-sibarani'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true),
        new OA\Property(property: 'alamat', type: 'string', nullable: true),
        new OA\Property(property: 'dusun', type: 'object', nullable: true, properties: [new OA\Property(property: 'id', type: 'string'), new OA\Property(property: 'nama', type: 'string')]),
        new OA\Property(property: 'latitude', type: 'number', example: 2.3312455),
        new OA\Property(property: 'longitude', type: 'number', example: 99.0614231),
        new OA\Property(property: 'telepon', type: 'string', nullable: true),
        new OA\Property(property: 'jam_operasional', type: 'string', nullable: true),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true),
        new OA\Property(property: 'maps_url', description: 'Tautan Google Maps', type: 'string'),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Lokasi */
class LokasiResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kategori' => ['value' => $this->kategori->value, 'label' => $this->kategori->label()],
            'nama' => $this->nama,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'alamat' => $this->alamat,
            'dusun' => $this->whenLoaded('dusun', fn () => $this->dusun ? ['id' => $this->dusun->id, 'nama' => $this->dusun->nama] : null),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'telepon' => $this->telepon,
            'jam_operasional' => $this->jam_operasional,
            'gambar_url' => FileStorage::url($this->gambar),
            'maps_url' => "https://www.google.com/maps/search/?api=1&query={$this->latitude},{$this->longitude}",
            'is_published' => $this->is_published,
        ];
    }
}
