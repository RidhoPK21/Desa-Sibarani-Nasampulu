<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisDokumenPpid;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DokumenPpidInput',
    required: ['judul', 'jenis'],
    properties: [
        new OA\Property(property: 'judul', type: 'string', maxLength: 255, example: 'Laporan Realisasi APBDes 2026'),
        new OA\Property(property: 'jenis', type: 'string', enum: ['berkala', 'serta_merta', 'setiap_saat', 'dasar_hukum'], example: 'berkala'),
        new OA\Property(property: 'deskripsi', type: 'string', nullable: true, example: 'Laporan realisasi pelaksanaan APBDes semester I.'),
        new OA\Property(property: 'tahun', type: 'integer', nullable: true, example: 2026),
        new OA\Property(property: 'tanggal_publikasi', description: 'Kosong = hari ini', type: 'string', format: 'date', nullable: true, example: '2026-12-22'),
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
    ]
)]
#[OA\Schema(
    schema: 'DokumenPpidMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/DokumenPpidInput'),
        new OA\Schema(properties: [new OA\Property(property: 'file', description: 'pdf/doc/docx/xls/xlsx, maks 10MB. Wajib saat membuat, opsional saat ubah', type: 'string', format: 'binary')]),
    ]
)]
class DokumenPpidRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published'];

    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'judul' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'jenis' => [$creating ? 'required' : 'sometimes', Rule::enum(JenisDokumenPpid::class)],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'tahun' => ['nullable', 'integer', 'min:1945', 'max:'.(now()->year + 1)],
            'tanggal_publikasi' => ['nullable', 'date_format:Y-m-d'],
            'is_published' => ['sometimes', 'boolean'],
            'file' => [
                $creating ? 'required' : 'nullable', 'file',
                'mimes:'.implode(',', config('desa.upload.document_mimes')),
                'max:'.config('desa.upload.document_max_kb'),
            ],
        ];
    }
}
