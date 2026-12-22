<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Banner;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Banner',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-5555-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'judul', type: 'string', example: 'Selamat Datang di Desa Sibarani Nasampulu'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true, example: 'Desa wisata di tepi Danau Toba.'),
        new OA\Property(property: 'gambar_url', type: 'string', example: 'https://desa.test/storage/banner/0193f1b2.webp'),
        new OA\Property(property: 'tautan', type: 'string', nullable: true, example: '/profil'),
        new OA\Property(property: 'urutan', type: 'integer', example: 1),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ]
)]
/** @mixin Banner */
class BannerResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'gambar_url' => FileStorage::url($this->gambar),
            'tautan' => $this->tautan,
            'urutan' => $this->urutan,
            'is_active' => $this->is_active,
        ];
    }
}
