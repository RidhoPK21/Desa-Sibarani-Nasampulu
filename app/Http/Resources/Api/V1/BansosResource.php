<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Bansos;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Bansos',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'jenis', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'nama_program', type: 'string', example: 'BLT Dana Desa 2026'),
        new OA\Property(property: 'sumber_dana', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'jumlah_penerima', type: 'integer', example: 45),
        new OA\Property(property: 'nilai_per_penerima', type: 'integer', nullable: true, example: 3600000),
        new OA\Property(property: 'total_anggaran', description: 'Manual atau penerima x nilai', type: 'integer', nullable: true, example: 162000000),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true),
    ]
)]
/** @mixin Bansos */
class BansosResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tahun' => $this->tahun,
            'jenis' => ['value' => $this->jenis->value, 'label' => $this->jenis->label()],
            'nama_program' => $this->nama_program,
            'sumber_dana' => ['value' => $this->sumber_dana->value, 'label' => $this->sumber_dana->label()],
            'jumlah_penerima' => $this->jumlah_penerima,
            'nilai_per_penerima' => $this->nilai_per_penerima,
            'total_anggaran' => $this->total_efektif,
            'keterangan' => $this->keterangan,
        ];
    }
}
