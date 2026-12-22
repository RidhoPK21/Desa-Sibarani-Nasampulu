<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriStatistik;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DusunStatistikInput',
    required: ['kategori', 'label', 'jumlah'],
    properties: [
        new OA\Property(property: 'kategori', type: 'string', enum: ['usia', 'pendidikan', 'pekerjaan', 'agama', 'perkawinan', 'golongan_darah', 'kewarganegaraan'], example: 'pendidikan'),
        new OA\Property(property: 'label', type: 'string', maxLength: 100, example: 'SMA/Sederajat'),
        new OA\Property(property: 'jumlah', type: 'integer', minimum: 0, example: 120),
    ]
)]
#[OA\Schema(
    schema: 'DusunInput',
    required: ['kode', 'nama'],
    properties: [
        new OA\Property(property: 'kode', description: 'Kode unik dusun (huruf/angka/-)', type: 'string', maxLength: 10, example: 'D01'),
        new OA\Property(property: 'nama', type: 'string', maxLength: 100, example: 'Dusun I Sibarani'),
        new OA\Property(property: 'kepala_dusun', type: 'string', nullable: true, example: 'Bapak Hutapea'),
        new OA\Property(property: 'jumlah_kk', type: 'integer', example: 85),
        new OA\Property(property: 'penduduk_laki', type: 'integer', example: 160),
        new OA\Property(property: 'penduduk_perempuan', type: 'integer', example: 172),
        new OA\Property(property: 'wajib_pilih_laki', description: 'Maks = penduduk_laki', type: 'integer', example: 110),
        new OA\Property(property: 'wajib_pilih_perempuan', description: 'Maks = penduduk_perempuan', type: 'integer', example: 120),
        new OA\Property(property: 'penduduk_sementara', type: 'integer', example: 6),
        new OA\Property(property: 'urutan', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'statistik', description: 'Jika dikirim, statistik pada kategori yang disertakan diganti seluruhnya. Kategori yang tidak dikirim tidak berubah.', type: 'array', items: new OA\Items(ref: '#/components/schemas/DusunStatistikInput'), example: [
            ['kategori' => 'usia', 'label' => '0-5 tahun', 'jumlah' => 30],
            ['kategori' => 'usia', 'label' => '6-17 tahun', 'jumlah' => 75],
            ['kategori' => 'agama', 'label' => 'Kristen Protestan', 'jumlah' => 300],
            ['kategori' => 'pendidikan', 'label' => 'SMA/Sederajat', 'jumlah' => 120],
            ['kategori' => 'pekerjaan', 'label' => 'Petani', 'jumlah' => 140],
            ['kategori' => 'perkawinan', 'label' => 'Kawin', 'jumlah' => 180],
        ]),
    ]
)]
class DusunRequest extends ApiRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'kode' => [$required, 'string', 'max:10', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('dusun', 'kode')->ignore($this->route('dusun'))],
            'nama' => [$required, 'string', 'max:100'],
            'kepala_dusun' => ['nullable', 'string', 'max:150'],
            'jumlah_kk' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            'penduduk_laki' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            'penduduk_perempuan' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            // wajib pilih (>= 17 tahun / sudah kawin) tidak boleh melebihi jumlah penduduk per jenis kelamin
            'wajib_pilih_laki' => ['sometimes', 'integer', 'min:0', 'max:'.(int) $this->input('penduduk_laki', $this->route('dusun')?->penduduk_laki ?? 1000000)],
            'wajib_pilih_perempuan' => ['sometimes', 'integer', 'min:0', 'max:'.(int) $this->input('penduduk_perempuan', $this->route('dusun')?->penduduk_perempuan ?? 1000000)],
            'penduduk_sementara' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'statistik' => ['sometimes', 'array', 'max:300'],
            'statistik.*.kategori' => ['required', Rule::enum(KategoriStatistik::class)],
            'statistik.*.label' => ['required', 'string', 'max:100'],
            'statistik.*.jumlah' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    // label dalam satu kategori tidak boleh ganda (sesuai unique index dusun_id+kategori+label)
    public function after(): array
    {
        return [function (Validator $validator) {
            $seen = [];
            foreach ((array) $this->input('statistik', []) as $i => $row) {
                $key = mb_strtolower(($row['kategori'] ?? '').'|'.trim((string) ($row['label'] ?? '')));
                if (isset($seen[$key])) {
                    $validator->errors()->add("statistik.{$i}.label", 'Label ganda dalam kategori yang sama.');
                }
                $seen[$key] = true;
            }
        }];
    }
}
