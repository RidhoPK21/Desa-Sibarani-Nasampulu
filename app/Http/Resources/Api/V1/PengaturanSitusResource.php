<?php

namespace App\Http\Resources\Api\V1;

use App\Models\PengaturanSitus;
use App\Services\Situs\PengaturanSitusService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PengaturanSitus',
    properties: [
        new OA\Property(property: 'jam_layanan', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'hari', type: 'string'), new OA\Property(property: 'buka', type: 'string', nullable: true), new OA\Property(property: 'tutup', type: 'string', nullable: true),
        ])),
        new OA\Property(property: 'status_layanan', description: 'Dihitung saat request (zona waktu aplikasi)', type: 'object', properties: [
            new OA\Property(property: 'buka', type: 'boolean'), new OA\Property(property: 'hari', type: 'string'), new OA\Property(property: 'jam', type: 'string', nullable: true),
        ]),
        new OA\Property(property: 'kontak_penting', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'tautan_terkait', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'teks_berjalan', type: 'string', nullable: true),
        new OA\Property(property: 'tampilkan_statistik_kunjungan', type: 'boolean'),
    ]
)]
/** @mixin PengaturanSitus */
class PengaturanSitusResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'jam_layanan' => $this->jam_layanan ?? [],
            'status_layanan' => app(PengaturanSitusService::class)->statusLayanan($this->resource),
            'kontak_penting' => $this->kontak_penting ?? [],
            'tautan_terkait' => $this->tautan_terkait ?? [],
            'teks_berjalan' => $this->teks_berjalan,
            'tampilkan_statistik_kunjungan' => $this->tampilkan_statistik_kunjungan,
        ];
    }
}
