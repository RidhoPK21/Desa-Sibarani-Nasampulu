<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'WisataInput',
    required: ['nama'],
    properties: [
        new OA\Property(property: 'nama', type: 'string', maxLength: 255, example: 'Pantai Pasir Putih Sibarani'),
        new OA\Property(property: 'ringkasan', type: 'string', maxLength: 500, nullable: true, example: 'Pantai berpasir putih di tepi Danau Toba.'),
        new OA\Property(property: 'konten', description: 'HTML, dibersihkan otomatis', type: 'string', nullable: true),
        new OA\Property(property: 'alamat', type: 'string', nullable: true, example: 'Dusun I'),
        new OA\Property(property: 'latitude', description: 'Isi berpasangan dengan longitude', type: 'number', format: 'float', nullable: true, example: 2.3321),
        new OA\Property(property: 'longitude', type: 'number', format: 'float', nullable: true, example: 99.0603),
        new OA\Property(property: 'harga_tiket', description: '0 = gratis, kosong = tidak diketahui', type: 'integer', nullable: true, example: 5000),
        new OA\Property(property: 'jam_buka', type: 'string', nullable: true, example: 'Setiap hari 08.00–18.00'),
        new OA\Property(property: 'fasilitas', type: 'array', items: new OA\Items(type: 'string'), example: ['Parkir', 'Toilet', 'Warung']),
        new OA\Property(property: 'kontak', type: 'string', nullable: true, example: '081234567890'),
        new OA\Property(property: 'is_unggulan', type: 'boolean', example: true),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(schema: 'WisataMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/WisataInput'),
    new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
])]
class WisataRequest extends ApiRequest
{
    protected array $booleanFields = ['is_unggulan', 'is_published', 'hapus_gambar'];

    // fasilitas dari textarea cms (satu per baris) diubah jadi array
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('fasilitas'))) {
            $this->merge(['fasilitas' => array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $this->input('fasilitas'))), 'strlen'))]);
        }
        parent::prepareForValidation();
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'nama' => [$required, 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['nullable', 'string', 'max:100000'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'harga_tiket' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'jam_buka' => ['nullable', 'string', 'max:100'],
            'fasilitas' => ['nullable', 'array', 'max:30'],
            'fasilitas.*' => ['string', 'max:60'],
            'kontak' => ['nullable', 'string', 'max:30'],
            'is_unggulan' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }
}
