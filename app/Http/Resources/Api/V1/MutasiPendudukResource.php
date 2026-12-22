<?php

namespace App\Http\Resources\Api\V1;

use App\Models\MutasiPenduduk;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'MutasiPenduduk',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'bulan', type: 'integer', example: 11),
        new OA\Property(property: 'dusun', type: 'object', nullable: true, properties: [new OA\Property(property: 'id', type: 'string'), new OA\Property(property: 'nama', type: 'string')]),
        new OA\Property(property: 'lahir_laki', type: 'integer'), new OA\Property(property: 'lahir_perempuan', type: 'integer'),
        new OA\Property(property: 'meninggal_laki', type: 'integer'), new OA\Property(property: 'meninggal_perempuan', type: 'integer'),
        new OA\Property(property: 'datang_laki', type: 'integer'), new OA\Property(property: 'datang_perempuan', type: 'integer'),
        new OA\Property(property: 'pindah_laki', type: 'integer'), new OA\Property(property: 'pindah_perempuan', type: 'integer'),
        new OA\Property(property: 'selisih', description: '(lahir + datang) - (meninggal + pindah)', type: 'integer', example: 2),
    ]
)]
/** @mixin MutasiPenduduk */
class MutasiPendudukResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $tambah = $this->lahir_laki + $this->lahir_perempuan + $this->datang_laki + $this->datang_perempuan;
        $kurang = $this->meninggal_laki + $this->meninggal_perempuan + $this->pindah_laki + $this->pindah_perempuan;

        return [
            'id' => $this->id,
            'tahun' => $this->tahun,
            'bulan' => $this->bulan,
            'dusun' => $this->dusun_id ? ['id' => $this->dusun_id, 'nama' => $this->whenLoaded('dusun', fn () => $this->dusun?->nama)] : null,
            ...$this->only(MutasiPenduduk::ANGKA),
            'selisih' => $tambah - $kurang,
        ];
    }
}
