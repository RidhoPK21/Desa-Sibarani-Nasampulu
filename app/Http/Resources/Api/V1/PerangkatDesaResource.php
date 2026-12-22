<?php

namespace App\Http\Resources\Api\V1;

use App\Models\PerangkatDesa;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PerangkatDesa',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-6666-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'nama', type: 'string', example: 'Bapak Sibarani'),
        new OA\Property(property: 'jabatan', type: 'string', example: 'Kepala Desa'),
        new OA\Property(property: 'kelompok', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'atasan_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'nip', description: 'Hanya untuk admin', type: 'string', nullable: true, example: '197001012000011001'),
        new OA\Property(property: 'foto_url', type: 'string', nullable: true, example: 'https://desa.test/storage/perangkat-desa/0193f1b2.webp'),
        new OA\Property(property: 'urutan', type: 'integer', example: 1),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ]
)]
/** @mixin PerangkatDesa */
class PerangkatDesaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'jabatan' => $this->jabatan,
            'kelompok' => ['value' => $this->kelompok->value, 'label' => $this->kelompok->label()],
            'atasan_id' => $this->atasan_id,
            // nip tidak ditampilkan ke publik (data pribadi pegawai)
            'nip' => $this->when($request->routeIs('admin.*'), $this->nip),
            'foto_url' => FileStorage::url($this->foto),
            'urutan' => $this->urutan,
            'is_active' => $this->is_active,
        ];
    }
}
