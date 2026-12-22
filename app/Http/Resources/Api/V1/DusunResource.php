<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\KategoriStatistik;
use App\Models\Dusun;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Dusun',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-9999-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'kode', type: 'string', example: 'D01'),
        new OA\Property(property: 'nama', type: 'string', example: 'Dusun I Sibarani'),
        new OA\Property(property: 'kepala_dusun', type: 'string', nullable: true, example: 'Bapak Hutapea'),
        new OA\Property(property: 'jumlah_kk', type: 'integer', example: 85),
        new OA\Property(property: 'penduduk_laki', type: 'integer', example: 160),
        new OA\Property(property: 'penduduk_perempuan', type: 'integer', example: 172),
        new OA\Property(property: 'wajib_pilih_laki', type: 'integer', example: 110),
        new OA\Property(property: 'wajib_pilih_perempuan', type: 'integer', example: 120),
        new OA\Property(property: 'penduduk_sementara', type: 'integer', example: 6),
        new OA\Property(property: 'total_penduduk', type: 'integer', example: 332),
        new OA\Property(property: 'urutan', type: 'integer', example: 1),
        new OA\Property(property: 'statistik', description: 'Dikelompokkan per kategori', type: 'object', example: [
            'usia' => [['label' => '0-5 tahun', 'jumlah' => 30]],
            'agama' => [['label' => 'Kristen Protestan', 'jumlah' => 300]],
            'pendidikan' => [], 'pekerjaan' => [], 'perkawinan' => [],
        ]),
    ]
)]
/** @mixin Dusun */
class DusunResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'kepala_dusun' => $this->kepala_dusun,
            'jumlah_kk' => $this->jumlah_kk,
            'penduduk_laki' => $this->penduduk_laki,
            'penduduk_perempuan' => $this->penduduk_perempuan,
            'wajib_pilih_laki' => $this->wajib_pilih_laki,
            'wajib_pilih_perempuan' => $this->wajib_pilih_perempuan,
            'penduduk_sementara' => $this->penduduk_sementara,
            'total_penduduk' => $this->total_penduduk,
            'urutan' => $this->urutan,
            'statistik' => $this->whenLoaded('statistik', function () {
                $grouped = array_fill_keys(KategoriStatistik::values(), []);
                foreach ($this->statistik as $row) {
                    $grouped[$row->kategori->value][] = ['label' => $row->label, 'jumlah' => $row->jumlah];
                }

                return $grouped;
            }),
        ];
    }
}
