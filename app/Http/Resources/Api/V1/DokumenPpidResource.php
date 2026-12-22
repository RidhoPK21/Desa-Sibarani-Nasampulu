<?php

namespace App\Http\Resources\Api\V1;

use App\Models\DokumenPpid;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DokumenPpid',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-4444-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'judul', type: 'string', example: 'Laporan Realisasi APBDes 2026'),
        new OA\Property(property: 'jenis', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true, example: 'Laporan realisasi semester I.'),
        new OA\Property(property: 'tahun', type: 'integer', nullable: true, example: 2026),
        new OA\Property(property: 'tanggal_publikasi', type: 'string', format: 'date', example: '2026-12-22'),
        new OA\Property(property: 'file_url', type: 'string', example: 'https://desa.test/storage/dokumen-ppid/0193f1b2.pdf'),
        new OA\Property(property: 'file_name', type: 'string', example: 'Laporan Realisasi 2026.pdf'),
        new OA\Property(property: 'file_mime', type: 'string', example: 'application/pdf'),
        new OA\Property(property: 'file_size', description: 'Ukuran dalam byte', type: 'integer', example: 524288),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin DokumenPpid */
class DokumenPpidResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'jenis' => ['value' => $this->jenis->value, 'label' => $this->jenis->label()],
            'deskripsi' => $this->deskripsi,
            'tahun' => $this->tahun,
            'tanggal_publikasi' => $this->tanggal_publikasi?->toDateString(),
            'file_url' => FileStorage::url($this->file_path),
            'file_name' => $this->file_name,
            'file_mime' => $this->file_mime,
            'file_size' => $this->file_size,
            'is_published' => $this->is_published,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
