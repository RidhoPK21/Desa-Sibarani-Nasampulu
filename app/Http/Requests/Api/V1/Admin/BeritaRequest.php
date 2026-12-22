<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'BeritaInput',
    required: ['judul', 'konten'],
    properties: [
        new OA\Property(property: 'judul', type: 'string', maxLength: 255, example: 'Gotong Royong Membersihkan Pantai Sibarani'),
        new OA\Property(property: 'ringkasan', type: 'string', maxLength: 500, nullable: true, example: 'Warga bergotong royong membersihkan pantai menjelang musim liburan.'),
        new OA\Property(property: 'konten', description: 'HTML dari editor; tag berbahaya otomatis dibersihkan', type: 'string', example: '<p>Pada hari Sabtu, warga Desa Sibarani Nasampulu...</p>'),
        new OA\Property(property: 'is_published', description: 'Butuh permission berita.publish; tanpa itu selalu disimpan sebagai draft', type: 'boolean', example: true),
        new OA\Property(property: 'published_at', description: 'Jadwal tayang (opsional). Kosong = sekarang', type: 'string', format: 'date-time', nullable: true, example: '2026-12-22 08:00:00'),
        new OA\Property(property: 'hapus_gambar', description: 'true untuk menghapus gambar yang ada (update)', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(
    schema: 'BeritaMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/BeritaInput'),
        new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB, maks 4000px', type: 'string', format: 'binary')]),
    ]
)]
class BeritaRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'judul' => [$required, 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => [$required, 'string', 'max:200000'],
            'is_published' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }
}
