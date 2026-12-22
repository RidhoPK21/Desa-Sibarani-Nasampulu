<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Wisata;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Wisata',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'nama', type: 'string', example: 'Pantai Pasir Putih Sibarani'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'ringkasan', type: 'string', nullable: true),
        new OA\Property(property: 'konten', description: 'Hanya pada detail', type: 'string', nullable: true),
        new OA\Property(property: 'alamat', type: 'string', nullable: true),
        new OA\Property(property: 'latitude', type: 'number', nullable: true),
        new OA\Property(property: 'longitude', type: 'number', nullable: true),
        new OA\Property(property: 'harga_tiket', type: 'integer', nullable: true, example: 5000),
        new OA\Property(property: 'harga_tiket_label', type: 'string', example: 'Rp5.000'),
        new OA\Property(property: 'jam_buka', type: 'string', nullable: true),
        new OA\Property(property: 'fasilitas', type: 'array', items: new OA\Items(type: 'string')),
        new OA\Property(property: 'kontak', type: 'string', nullable: true),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true),
        new OA\Property(property: 'is_unggulan', type: 'boolean'),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Wisata */
class WisataResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'slug' => $this->slug,
            'ringkasan' => $this->ringkasan,
            'konten' => $this->when(! $request->routeIs('*.index', 'public.beranda'), fn () => $this->konten),
            'alamat' => $this->alamat,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'harga_tiket' => $this->harga_tiket,
            'harga_tiket_label' => match (true) {
                $this->harga_tiket === null => 'Hubungi pengelola',
                $this->harga_tiket === 0 => 'Gratis',
                default => 'Rp'.number_format($this->harga_tiket, 0, ',', '.'),
            },
            'jam_buka' => $this->jam_buka,
            'fasilitas' => $this->fasilitas ?? [],
            'kontak' => $this->kontak,
            'gambar_url' => FileStorage::url($this->gambar),
            'is_unggulan' => $this->is_unggulan,
            'is_published' => $this->is_published,
        ];
    }
}
