<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Idm;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Idm',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-8888-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'skor_iks', type: 'number', example: 0.7543),
        new OA\Property(property: 'skor_ike', type: 'number', example: 0.6012),
        new OA\Property(property: 'skor_ikl', type: 'number', example: 0.6667),
        new OA\Property(property: 'skor_idm', type: 'number', example: 0.6741),
        new OA\Property(property: 'status', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: 'Hasil pemutakhiran IDM 2026'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin Idm */
class IdmResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tahun' => $this->tahun,
            'skor_iks' => (float) $this->skor_iks,
            'skor_ike' => (float) $this->skor_ike,
            'skor_ikl' => (float) $this->skor_ikl,
            'skor_idm' => (float) $this->skor_idm,
            'status' => ['value' => $this->status->value, 'label' => $this->status->label()],
            'keterangan' => $this->keterangan,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
