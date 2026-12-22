<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Kegiatan;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Kegiatan',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-3333-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'jenis', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'judul', type: 'string', example: 'Penyaluran BLT Dana Desa Tahap I'),
        new OA\Property(property: 'slug', type: 'string', example: 'penyaluran-blt-dana-desa-tahap-i'),
        new OA\Property(property: 'deskripsi', description: 'Hanya pada detail', type: 'string', nullable: true, example: '<p>Penyaluran BLT kepada 45 KPM.</p>'),
        new OA\Property(property: 'lokasi', type: 'string', nullable: true, example: 'Balai Desa'),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true, example: 'https://desa.test/storage/kegiatan/0193f1b2.webp'),
        new OA\Property(property: 'tanggal_mulai', type: 'string', format: 'date', example: '2027-01-10'),
        new OA\Property(property: 'tanggal_selesai', type: 'string', format: 'date', nullable: true, example: '2027-01-12'),
        new OA\Property(property: 'status', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin Kegiatan */
class KegiatanResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jenis' => ['value' => $this->jenis->value, 'label' => $this->jenis->label()],
            'judul' => $this->judul,
            'slug' => $this->slug,
            'deskripsi' => $this->when(! $request->routeIs('*.index', 'public.beranda', 'admin.dashboard'), fn () => $this->deskripsi),
            'lokasi' => $this->lokasi,
            'gambar_url' => FileStorage::url($this->gambar),
            'tanggal_mulai' => $this->tanggal_mulai?->toDateString(),
            'tanggal_selesai' => $this->tanggal_selesai?->toDateString(),
            'status' => ['value' => $this->status->value, 'label' => $this->status->label()],
            'is_published' => $this->is_published,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
