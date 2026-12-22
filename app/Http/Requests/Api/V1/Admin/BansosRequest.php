<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisBansos;
use App\Enums\SumberDana;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'BansosInput',
    required: ['tahun', 'jenis', 'nama_program', 'sumber_dana', 'jumlah_penerima'],
    properties: [
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'jenis', type: 'string', enum: ['pkh', 'bpnt', 'blt_dd', 'pip', 'pbi_jk', 'bantuan_pangan', 'bansos_daerah', 'lainnya'], example: 'blt_dd'),
        new OA\Property(property: 'nama_program', type: 'string', maxLength: 150, example: 'BLT Dana Desa 2026'),
        new OA\Property(property: 'sumber_dana', type: 'string', enum: ['apbn', 'apbd_provinsi', 'apbd_kabupaten', 'dana_desa', 'lainnya'], example: 'dana_desa'),
        new OA\Property(property: 'jumlah_penerima', description: 'KPM / jiwa penerima', type: 'integer', example: 45),
        new OA\Property(property: 'nilai_per_penerima', description: 'Rupiah per penerima per tahun', type: 'integer', nullable: true, example: 3600000),
        new OA\Property(property: 'total_anggaran', description: 'Kosongkan untuk dihitung otomatis', type: 'integer', nullable: true, example: null),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true),
    ]
)]
class BansosRequest extends ApiRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $current = $this->route('bansos');

        return [
            'tahun' => [$required, 'integer', 'between:2000,2100'],
            'jenis' => [$required, Rule::enum(JenisBansos::class)],
            'nama_program' => [$required, 'string', 'max:150',
                Rule::unique('bansos')->ignore($current)->where('tahun', $this->input('tahun', $current?->tahun))->where('jenis', $this->input('jenis', $current?->jenis?->value))],
            'sumber_dana' => [$required, Rule::enum(SumberDana::class)],
            'jumlah_penerima' => [$required, 'integer', 'min:0', 'max:1000000'],
            'nilai_per_penerima' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'total_anggaran' => ['nullable', 'integer', 'min:0', 'max:1000000000000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['nama_program.unique' => 'Program dengan nama & jenis ini sudah ada untuk tahun tersebut.'];
    }
}
