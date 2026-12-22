<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PerangkatDesaInput',
    required: ['nama', 'jabatan'],
    properties: [
        new OA\Property(property: 'nama', type: 'string', maxLength: 150, example: 'Bapak Sibarani'),
        new OA\Property(property: 'jabatan', type: 'string', maxLength: 100, example: 'Kepala Desa'),
        new OA\Property(property: 'nip', type: 'string', maxLength: 30, nullable: true, example: '197001012000011001'),
        new OA\Property(property: 'urutan', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_foto', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(
    schema: 'PerangkatDesaMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/PerangkatDesaInput'),
        new OA\Schema(properties: [new OA\Property(property: 'foto', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
    ]
)]
class PerangkatDesaRequest extends ApiRequest
{
    protected array $booleanFields = ['is_active', 'hapus_foto'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'nama' => [$required, 'string', 'max:150'],
            'jabatan' => [$required, 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 ]+$/'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'is_active' => ['sometimes', 'boolean'],
            'foto' => $this->imageRules(),
            'hapus_foto' => ['sometimes', 'boolean'],
        ];
    }
}
