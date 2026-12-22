<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisKegiatan;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'KegiatanInput',
    required: ['jenis', 'judul', 'tanggal_mulai'],
    properties: [
        new OA\Property(property: 'jenis', type: 'string', enum: ['kegiatan_kerja', 'program_kerja', 'bantuan_sosial'], example: 'program_kerja'),
        new OA\Property(property: 'judul', type: 'string', maxLength: 255, example: 'Penyaluran BLT Dana Desa Tahap I'),
        new OA\Property(property: 'deskripsi', description: 'HTML, dibersihkan otomatis', type: 'string', nullable: true, example: '<p>Penyaluran BLT kepada 45 KPM.</p>'),
        new OA\Property(property: 'lokasi', type: 'string', nullable: true, example: 'Balai Desa Sibarani Nasampulu'),
        new OA\Property(property: 'tanggal_mulai', type: 'string', format: 'date', example: '2027-01-10'),
        new OA\Property(property: 'tanggal_selesai', description: 'Harus >= tanggal_mulai', type: 'string', format: 'date', nullable: true, example: '2027-01-12'),
        new OA\Property(property: 'dibatalkan', type: 'boolean', example: false),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'hapus_gambar', type: 'boolean', example: false),
    ]
)]
#[OA\Schema(
    schema: 'KegiatanMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/KegiatanInput'),
        new OA\Schema(properties: [new OA\Property(property: 'gambar', description: 'jpg/jpeg/png/webp, maks 4MB', type: 'string', format: 'binary')]),
    ]
)]
class KegiatanRequest extends ApiRequest
{
    protected array $booleanFields = ['dibatalkan', 'is_published', 'hapus_gambar'];

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        // saat update tanpa tanggal_mulai baru, tanggal_selesai dibandingkan dengan tanggal_mulai yang tersimpan
        $mulai = $this->input('tanggal_mulai', $this->route('kegiatan')?->tanggal_mulai?->toDateString());

        return [
            'jenis' => [$required, Rule::enum(JenisKegiatan::class)],
            'judul' => [$required, 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:100000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => [$required, 'date_format:Y-m-d'],
            'tanggal_selesai' => array_values(array_filter(['nullable', 'date_format:Y-m-d', is_string($mulai) ? 'after_or_equal:'.$mulai : null])),
            'dibatalkan' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'gambar' => $this->imageRules(),
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }
}
