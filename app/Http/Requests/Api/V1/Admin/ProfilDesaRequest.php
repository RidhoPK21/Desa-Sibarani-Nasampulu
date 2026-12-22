<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Models\ProfilDesa;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfilDesaInput',
    description: 'Semua field opsional (partial update). Field gambar hanya lewat multipart.',
    properties: [
        new OA\Property(property: 'nama_desa', type: 'string', example: 'Desa Sibarani Nasampulu'),
        new OA\Property(property: 'kode_desa', type: 'string', nullable: true, example: '1212052001'),
        new OA\Property(property: 'kecamatan', type: 'string', nullable: true, example: 'Laguboti'),
        new OA\Property(property: 'kabupaten', type: 'string', nullable: true, example: 'Toba'),
        new OA\Property(property: 'provinsi', type: 'string', nullable: true, example: 'Sumatera Utara'),
        new OA\Property(property: 'kode_pos', type: 'string', nullable: true, example: '22381'),
        new OA\Property(property: 'alamat_kantor', type: 'string', nullable: true, example: 'Jl. Sisingamangaraja No. 1'),
        new OA\Property(property: 'telepon', type: 'string', nullable: true, example: '0632-123456'),
        new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'pemdes@sibaraninasampulu.desa.id'),
        new OA\Property(property: 'luas_wilayah', description: 'Hektar', type: 'number', nullable: true, example: 512.75),
        new OA\Property(property: 'batas_utara', type: 'string', nullable: true, example: 'Danau Toba'),
        new OA\Property(property: 'batas_selatan', type: 'string', nullable: true, example: 'Desa Pardinggaran'),
        new OA\Property(property: 'batas_timur', type: 'string', nullable: true, example: 'Desa Ompu Raja Hutapea'),
        new OA\Property(property: 'batas_barat', type: 'string', nullable: true, example: 'Desa Haunatas'),
        new OA\Property(property: 'latitude', type: 'number', nullable: true, example: 2.3601234),
        new OA\Property(property: 'longitude', type: 'number', nullable: true, example: 99.1534567),
        new OA\Property(property: 'sejarah', description: 'HTML', type: 'string', nullable: true, example: '<p>Desa Sibarani Nasampulu berdiri sejak...</p>'),
        new OA\Property(property: 'visi', type: 'string', nullable: true, example: 'Terwujudnya desa yang maju, mandiri, dan berbudaya.'),
        new OA\Property(property: 'misi', description: 'HTML', type: 'string', nullable: true, example: '<ol><li>Meningkatkan pelayanan publik</li></ol>'),
        new OA\Property(property: 'nama_kepala_desa', type: 'string', nullable: true, example: 'Bapak Sibarani'),
        new OA\Property(property: 'kata_sambutan', description: 'HTML', type: 'string', nullable: true, example: '<p>Horas! Selamat datang...</p>'),
        new OA\Property(property: 'media_sosial', type: 'object', nullable: true, example: ['facebook' => 'https://facebook.com/desasibarani', 'instagram' => 'https://instagram.com/desasibarani', 'youtube' => null, 'tiktok' => null]),
        new OA\Property(property: 'hapus_gambar', description: 'Daftar field gambar yang dihapus', type: 'array', items: new OA\Items(type: 'string', enum: ['foto_kepala_desa', 'logo', 'gambar_struktur_organisasi', 'gambar_peta']), example: ['gambar_peta']),
    ]
)]
#[OA\Schema(
    schema: 'ProfilDesaMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/ProfilDesaInput'),
        new OA\Schema(properties: [
            new OA\Property(property: 'foto_kepala_desa', type: 'string', format: 'binary'),
            new OA\Property(property: 'logo', type: 'string', format: 'binary'),
            new OA\Property(property: 'gambar_struktur_organisasi', type: 'string', format: 'binary'),
            new OA\Property(property: 'gambar_peta', type: 'string', format: 'binary'),
        ]),
    ]
)]
class ProfilDesaRequest extends ApiRequest
{
    public const SOSMED = ['facebook', 'instagram', 'youtube', 'tiktok', 'x'];

    public function rules(): array
    {
        $rules = [
            'nama_desa' => ['sometimes', 'required', 'string', 'max:150'],
            'kode_desa' => ['nullable', 'string', 'max:20', 'regex:/^[0-9.]+$/'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10', 'regex:/^[0-9]+$/'],
            'alamat_kantor' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-() ]+$/'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'luas_wilayah' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'batas_utara' => ['nullable', 'string', 'max:255'],
            'batas_selatan' => ['nullable', 'string', 'max:255'],
            'batas_timur' => ['nullable', 'string', 'max:255'],
            'batas_barat' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'sejarah' => ['nullable', 'string', 'max:100000'],
            'visi' => ['nullable', 'string', 'max:2000'],
            'misi' => ['nullable', 'string', 'max:20000'],
            'nama_kepala_desa' => ['nullable', 'string', 'max:150'],
            'kata_sambutan' => ['nullable', 'string', 'max:20000'],
            'media_sosial' => ['nullable', 'array:'.implode(',', self::SOSMED)],
            'hapus_gambar' => ['sometimes', 'array'],
            'hapus_gambar.*' => ['string', 'in:'.implode(',', ProfilDesa::IMAGE_FIELDS)],
        ];
        foreach (self::SOSMED as $key) {
            $rules["media_sosial.{$key}"] = ['nullable', 'url:https', 'max:255'];
        }
        foreach (ProfilDesa::IMAGE_FIELDS as $field) {
            $rules[$field] = $this->imageRules();
        }

        return $rules;
    }
}
