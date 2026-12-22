<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'BannerInput',
    required: ['judul'],
    properties: [
        new OA\Property(property: 'judul', type: 'string', maxLength: 150, example: 'Selamat Datang di Desa Sibarani Nasampulu'),
        new OA\Property(property: 'deskripsi', type: 'string', maxLength: 500, nullable: true, example: 'Desa wisata di tepi Danau Toba.'),
        new OA\Property(property: 'tautan', description: 'URL http/https atau path internal diawali "/"', type: 'string', nullable: true, example: '/profil'),
        new OA\Property(property: 'urutan', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ]
)]
#[OA\Schema(
    schema: 'BannerMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/BannerInput'),
        new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'Wajib saat membuat. jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
    ]
)]
class BannerRequest extends ApiRequest
{
    protected array $booleanFields = ['is_active'];

    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'judul' => [$creating ? 'required' : 'sometimes', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            // hanya http(s) atau path relatif: tolak javascript:, data:, dan //host (open redirect)
            'tautan' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/[^\s]+|\/(?!\/)[^\s]*)$/i'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'is_active' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules($creating),
        ];
    }
}
