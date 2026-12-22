<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Services\Katalog\GaleriService;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'GaleriInput',
    required: ['judul', 'tanggal'],
    properties: [
        new OA\Property(property: 'judul', type: 'string', maxLength: 255, example: 'Festival Danau Toba 2026'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true, example: 'Dokumentasi festival budaya.'),
        new OA\Property(property: 'tanggal', type: 'string', format: 'date', example: '2026-12-01'),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_foto', description: 'ID foto yang dihapus', type: 'array', items: new OA\Items(type: 'integer'), example: [3, 4]),
        new OA\Property(property: 'keterangan_foto', description: 'Map id foto => keterangan', type: 'object', example: ['5' => 'Tarian tor-tor']),
    ]
)]
#[OA\Schema(schema: 'GaleriMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/GaleriInput'),
    new OA\Schema(properties: [new OA\Property(property: 'foto[]', description: 'Maks 20 file per kiriman, jpg/png/webp', type: 'array', items: new OA\Items(type: 'string', format: 'binary'))]),
])]
class GaleriRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'judul' => [$required, 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'tanggal' => [$required, 'date_format:Y-m-d'],
            'is_published' => ['sometimes', 'boolean'],
            'foto' => ['sometimes', 'array', 'max:20'],
            'foto.*' => $this->imageRules(true),
            'hapus_foto' => ['sometimes', 'array', 'max:'.GaleriService::MAKS_FOTO],
            'hapus_foto.*' => ['integer'],
            'keterangan_foto' => ['sometimes', 'array', 'max:'.GaleriService::MAKS_FOTO],
            'keterangan_foto.*' => ['nullable', 'string', 'max:255'],
        ];
    }
}
