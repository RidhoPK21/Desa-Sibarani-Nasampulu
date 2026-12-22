<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriProduk;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProdukInput',
    required: ['kategori', 'nama', 'harga', 'nama_usaha', 'whatsapp'],
    properties: [
        new OA\Property(property: 'kategori', type: 'string', enum: ['makanan', 'minuman', 'kerajinan', 'hasil_tani', 'hasil_perikanan', 'fashion', 'jasa', 'lainnya'], example: 'makanan'),
        new OA\Property(property: 'nama', type: 'string', maxLength: 255, example: 'Kacang Sihobuk'),
        new OA\Property(property: 'deskripsi', description: 'HTML, dibersihkan otomatis', type: 'string', nullable: true),
        new OA\Property(property: 'harga', type: 'integer', minimum: 0, example: 35000),
        new OA\Property(property: 'harga_coret', description: 'Harga sebelum diskon, harus > harga', type: 'integer', nullable: true, example: 40000),
        new OA\Property(property: 'satuan', type: 'string', nullable: true, example: 'per 500 gram'),
        new OA\Property(property: 'nama_usaha', type: 'string', example: 'UMKM Boru Sitorus'),
        new OA\Property(property: 'pemilik', type: 'string', nullable: true, example: 'Ibu R. Sitorus'),
        new OA\Property(property: 'whatsapp', type: 'string', example: '081234567890'),
        new OA\Property(property: 'alamat', type: 'string', nullable: true, example: 'Dusun III'),
        new OA\Property(property: 'is_tersedia', type: 'boolean', example: true),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(schema: 'ProdukMultipartInput', allOf: [
    new OA\Schema(ref: '#/components/schemas/ProdukInput'),
    new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
])]
class ProdukRequest extends ApiRequest
{
    protected array $booleanFields = ['is_tersedia', 'is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $harga = $this->input('harga', $this->route('produk')?->harga);

        return [
            'kategori' => [$required, Rule::enum(KategoriProduk::class)],
            'nama' => [$required, 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:50000'],
            'harga' => [$required, 'integer', 'min:0', 'max:1000000000'],
            'harga_coret' => array_values(array_filter(['nullable', 'integer', is_numeric($harga) ? 'gt:'.(int) $harga : null])),
            'satuan' => ['nullable', 'string', 'max:30'],
            'nama_usaha' => [$required, 'string', 'max:150'],
            'pemilik' => ['nullable', 'string', 'max:150'],
            'whatsapp' => [$required, 'string', 'regex:/^(\+?62|0)[\s\-]?8[0-9\s\-]{7,14}$/'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'is_tersedia' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['whatsapp.regex' => 'Nomor WhatsApp tidak valid (contoh: 081234567890).', 'harga_coret.gt' => 'Harga coret harus lebih besar dari harga jual.'];
    }
}
