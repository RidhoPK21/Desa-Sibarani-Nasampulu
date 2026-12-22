<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Apbdes;
use App\Services\Apbdes\ApbdesSummary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ApbdesRingkasanNilai',
    properties: [
        new OA\Property(property: 'pendapatan', type: 'number', example: 1270000000),
        new OA\Property(property: 'belanja', type: 'number', example: 1250000000),
        new OA\Property(property: 'surplus_defisit', type: 'number', example: 20000000),
        new OA\Property(property: 'pembiayaan_penerimaan', type: 'number', example: 25000000),
        new OA\Property(property: 'pembiayaan_pengeluaran', type: 'number', example: 0),
        new OA\Property(property: 'pembiayaan_netto', type: 'number', example: 25000000),
        new OA\Property(property: 'silpa', type: 'number', example: 45000000),
    ]
)]
#[OA\Schema(
    schema: 'ApbdesItem',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 12),
        new OA\Property(property: 'jenis', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'bidang', allOf: [new OA\Schema(ref: '#/components/schemas/Option')], nullable: true),
        new OA\Property(property: 'uraian', type: 'string', example: 'Pembangunan jalan usaha tani'),
        new OA\Property(property: 'anggaran', type: 'number', example: 450000000),
        new OA\Property(property: 'realisasi', type: 'number', example: 225000000),
        new OA\Property(property: 'urutan', type: 'integer', example: 4),
    ]
)]
#[OA\Schema(
    schema: 'Apbdes',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-7777-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'tahun', type: 'integer', example: 2027),
        new OA\Property(property: 'versi', type: 'integer', example: 2),
        new OA\Property(property: 'label_versi', type: 'string', example: 'APBDes Perubahan ke-1'),
        new OA\Property(property: 'is_aktif', type: 'boolean', example: true),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: 'Penyesuaian pagu Dana Desa'),
        new OA\Property(property: 'ringkasan', properties: [
            new OA\Property(property: 'anggaran', ref: '#/components/schemas/ApbdesRingkasanNilai'),
            new OA\Property(property: 'realisasi', ref: '#/components/schemas/ApbdesRingkasanNilai'),
            new OA\Property(property: 'persentase_realisasi', type: 'object', example: ['pendapatan' => 50.5, 'belanja' => 48.2]),
            new OA\Property(property: 'belanja_per_bidang', description: 'Hanya pada detail', type: 'array', items: new OA\Items(type: 'object'), example: [['bidang' => 'pelaksanaan_pembangunan', 'label' => 'Pelaksanaan Pembangunan Desa', 'anggaran' => 450000000, 'realisasi' => 225000000]]),
        ], type: 'object'),
        new OA\Property(property: 'items', description: 'Hanya pada detail', type: 'array', items: new OA\Items(ref: '#/components/schemas/ApbdesItem')),
        new OA\Property(property: 'penulis', type: 'string', nullable: true, example: 'Admin Desa'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin Apbdes */
class ApbdesResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $withItems = $this->relationLoaded('items');

        return [
            'id' => $this->id,
            'tahun' => $this->tahun,
            'versi' => $this->versi,
            'label_versi' => $this->versi === 1 ? 'APBDes Murni' : 'APBDes Perubahan ke-'.($this->versi - 1),
            'is_aktif' => $this->is_aktif,
            'keterangan' => $this->keterangan,
            'ringkasan' => $withItems ? ApbdesSummary::fromItems($this->resource) : ApbdesSummary::fromSums($this->resource),
            'items' => $this->when($withItems, fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'jenis' => ['value' => $item->jenis->value, 'label' => $item->jenis->label()],
                'bidang' => $item->bidang ? ['value' => $item->bidang->value, 'label' => $item->bidang->label()] : null,
                'uraian' => $item->uraian,
                'anggaran' => (float) $item->anggaran,
                'realisasi' => (float) $item->realisasi,
                'urutan' => $item->urutan,
            ])),
            'penulis' => $this->whenLoaded('author', fn () => $this->author?->name),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
