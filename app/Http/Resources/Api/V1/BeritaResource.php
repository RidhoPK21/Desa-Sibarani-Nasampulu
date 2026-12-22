<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Berita;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Berita',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-2222-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'judul', type: 'string', example: 'Gotong Royong Membersihkan Pantai Sibarani'),
        new OA\Property(property: 'slug', type: 'string', example: 'gotong-royong-membersihkan-pantai-sibarani'),
        new OA\Property(property: 'ringkasan', type: 'string', nullable: true, example: 'Warga bergotong royong membersihkan pantai.'),
        new OA\Property(property: 'konten', description: 'Hanya pada detail', type: 'string', example: '<p>Pada hari Sabtu...</p>'),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true, example: 'https://desa.test/storage/berita/0193f1b2.webp'),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'published_at', type: 'string', format: 'date-time', nullable: true, example: '2026-12-22T08:00:00+07:00'),
        new OA\Property(property: 'penulis', type: 'string', nullable: true, example: 'Admin Desa'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin Berita */
class BeritaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'ringkasan' => $this->ringkasan,
            'konten' => $this->when(! $request->routeIs('*.index', 'public.beranda', 'admin.dashboard'), fn () => $this->konten),
            'gambar_url' => FileStorage::url($this->gambar),
            'is_published' => $this->is_published,
            'published_at' => $this->published_at?->toIso8601String(),
            'penulis' => $this->whenLoaded('author', fn () => $this->author?->name),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
