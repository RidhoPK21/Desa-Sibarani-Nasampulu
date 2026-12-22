<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisLembaga;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LembagaInput',
    required: ['jenis', 'nama'],
    properties: [
        new OA\Property(property: 'jenis', type: 'string', enum: ['bpd', 'lpm', 'pkk', 'karang_taruna', 'linmas', 'posyandu', 'bumdes', 'lembaga_adat', 'kelompok_tani', 'lainnya'], example: 'bpd'),
        new OA\Property(property: 'nama', type: 'string', example: 'Badan Permusyawaratan Desa Sibarani Nasampulu'),
        new OA\Property(property: 'singkatan', type: 'string', nullable: true, example: 'BPD'),
        new OA\Property(property: 'ringkasan', type: 'string', maxLength: 500, nullable: true),
        new OA\Property(property: 'konten', description: 'Tugas & fungsi (HTML)', type: 'string', nullable: true),
        new OA\Property(property: 'dasar_hukum', type: 'string', nullable: true, example: 'Permendagri 110/2016'),
        new OA\Property(property: 'alamat', type: 'string', nullable: true),
        new OA\Property(property: 'kontak', type: 'string', nullable: true),
        new OA\Property(property: 'urutan', type: 'integer', example: 1),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
        new OA\Property(property: 'pengurus', description: 'Mengganti seluruh susunan pengurus bila dikirim; urutan mengikuti array', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'nama', type: 'string', example: 'J. Sitorus'), new OA\Property(property: 'jabatan', type: 'string', example: 'Ketua'),
        ])),
    ]
)]
#[OA\Schema(schema: 'LembagaMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/LembagaInput'),
    new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'Logo/foto, jpg/png/webp maks 4MB', type: 'string', format: 'binary')]),
])]
class LembagaRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'jenis' => [$required, Rule::enum(JenisLembaga::class)],
            'nama' => [$required, 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:30'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['nullable', 'string', 'max:100000'],
            'dasar_hukum' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:30'],
            'urutan' => ['sometimes', 'integer', 'min:0', 'max:65000'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
            'pengurus' => ['sometimes', 'nullable', 'array', 'max:100'],
            'pengurus.*.nama' => ['required', 'string', 'max:150'],
            'pengurus.*.jabatan' => ['required', 'string', 'max:100'],
        ];
    }
}
