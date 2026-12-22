<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Stunting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Stunting',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'dusun', description: 'null = rekap desa', type: 'object', nullable: true, properties: [new OA\Property(property: 'id', type: 'string'), new OA\Property(property: 'nama', type: 'string')]),
        new OA\Property(property: 'jumlah_balita', type: 'integer', example: 120),
        new OA\Property(property: 'balita_stunting', type: 'integer', example: 14),
        new OA\Property(property: 'balita_wasting', type: 'integer', example: 5),
        new OA\Property(property: 'balita_underweight', type: 'integer', example: 9),
        new OA\Property(property: 'jumlah_baduta', type: 'integer', example: 48),
        new OA\Property(property: 'ibu_hamil', type: 'integer', example: 20),
        new OA\Property(property: 'ibu_hamil_kek', type: 'integer', example: 3),
        new OA\Property(property: 'keluarga_berisiko', type: 'integer', example: 37),
        new OA\Property(property: 'prevalensi_stunting', description: 'Persen', type: 'number', nullable: true, example: 11.67),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true),
    ]
)]
/** @mixin Stunting */
class StuntingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tahun' => $this->tahun,
            'dusun' => $this->dusun_id ? ['id' => $this->dusun_id, 'nama' => $this->whenLoaded('dusun', fn () => $this->dusun?->nama)] : null,
            ...$this->only(Stunting::ANGKA),
            'prevalensi_stunting' => Stunting::prevalensi($this->balita_stunting, $this->jumlah_balita),
            'keterangan' => $this->keterangan,
        ];
    }
}
