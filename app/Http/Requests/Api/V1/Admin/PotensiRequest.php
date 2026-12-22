<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriPotensi;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PotensiInput',
    required: ['kategori', 'judul'],
    properties: [
        new OA\Property(property: 'kategori', type: 'string', enum: ['pertanian', 'perkebunan', 'perikanan', 'peternakan', 'pariwisata', 'kerajinan', 'sumber_daya_alam', 'lainnya'], example: 'perikanan'),
        new OA\Property(property: 'judul', type: 'string', maxLength: 255, example: 'Budidaya Ikan Mujair Keramba Danau Toba'),
        new OA\Property(property: 'ringkasan', type: 'string', maxLength: 500, nullable: true, example: 'Lebih dari 40 keramba aktif dikelola warga.'),
        new OA\Property(property: 'konten', description: 'HTML, dibersihkan otomatis', type: 'string', nullable: true, example: '<p>Produksi rata-rata 3 ton per bulan.</p>'),
        new OA\Property(property: 'urutan', type: 'integer', minimum: 0, example: 1),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(schema: 'PotensiMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/PotensiInput'),
    new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
])]
class PotensiRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'kategori' => [$required, Rule::enum(KategoriPotensi::class)],
            'judul' => [$required, 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['nullable', 'string', 'max:100000'],
            'urutan' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }
}
