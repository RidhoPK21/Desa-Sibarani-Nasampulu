<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriLokasi;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LokasiInput',
    required: ['kategori', 'nama', 'latitude', 'longitude'],
    properties: [
        new OA\Property(property: 'kategori', type: 'string', enum: ['kantor_pemerintahan', 'pendidikan', 'kesehatan', 'ibadah', 'usaha', 'wisata', 'fasilitas_umum'], example: 'pendidikan'),
        new OA\Property(property: 'nama', type: 'string', maxLength: 255, example: 'SD Negeri 173 Sibarani'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true, example: 'Sekolah dasar negeri dengan 6 rombel.'),
        new OA\Property(property: 'alamat', type: 'string', nullable: true, example: 'Dusun II, Sibarani Nasampulu'),
        new OA\Property(property: 'dusun_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'latitude', type: 'number', format: 'float', minimum: -90, maximum: 90, example: 2.3312455),
        new OA\Property(property: 'longitude', type: 'number', format: 'float', minimum: -180, maximum: 180, example: 99.0614231),
        new OA\Property(property: 'telepon', type: 'string', nullable: true, example: '0632-123456'),
        new OA\Property(property: 'jam_operasional', type: 'string', nullable: true, example: 'Senin–Sabtu 07.00–13.00'),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(schema: 'LokasiMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/LokasiInput'),
    new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
])]
class LokasiRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'kategori' => [$required, Rule::enum(KategoriLokasi::class)],
            'nama' => [$required, 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'dusun_id' => ['nullable', 'uuid', Rule::exists('dusun', 'id')],
            'latitude' => [$required, 'numeric', 'between:-90,90'],
            'longitude' => [$required, 'numeric', 'between:-180,180'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'jam_operasional' => ['nullable', 'string', 'max:100'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }
}
