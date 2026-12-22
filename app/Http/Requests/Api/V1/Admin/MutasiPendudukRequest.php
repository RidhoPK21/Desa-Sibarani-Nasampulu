<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Models\MutasiPenduduk;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'MutasiPendudukInput',
    required: ['tahun', 'bulan'],
    properties: [
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'bulan', type: 'integer', minimum: 1, maximum: 12, example: 11),
        new OA\Property(property: 'dusun_id', description: 'Kosong = rekap desa', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'lahir_laki', type: 'integer', example: 2),
        new OA\Property(property: 'lahir_perempuan', type: 'integer', example: 1),
        new OA\Property(property: 'meninggal_laki', type: 'integer', example: 1),
        new OA\Property(property: 'meninggal_perempuan', type: 'integer', example: 0),
        new OA\Property(property: 'datang_laki', type: 'integer', example: 1),
        new OA\Property(property: 'datang_perempuan', type: 'integer', example: 2),
        new OA\Property(property: 'pindah_laki', type: 'integer', example: 0),
        new OA\Property(property: 'pindah_perempuan', type: 'integer', example: 1),
    ]
)]
class MutasiPendudukRequest extends ApiRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'tahun' => [$required, 'integer', 'between:2000,2100'],
            'bulan' => [$required, 'integer', 'between:1,12'],
            'dusun_id' => ['nullable', 'uuid', Rule::exists('dusun', 'id')],
        ] + array_fill_keys(MutasiPenduduk::ANGKA, ['sometimes', 'integer', 'min:0', 'max:100000']);
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $current = $this->route('mutasiPenduduk');
            $get = fn (string $f) => $this->has($f) ? $this->input($f) : $current?->{$f};
            $periode = now()->setDate((int) $get('tahun'), (int) $get('bulan'), 1);
            if ($periode->isAfter(now()->endOfMonth())) {
                $v->errors()->add('bulan', 'Periode mutasi tidak boleh di masa depan.');
            }
            $duplikat = MutasiPenduduk::query()->where('tahun', $get('tahun'))->where('bulan', $get('bulan'))
                ->when($get('dusun_id'), fn ($q, $d) => $q->where('dusun_id', $d), fn ($q) => $q->whereNull('dusun_id'))
                ->when($current, fn ($q) => $q->whereKeyNot($current->getKey()))->exists();
            if ($duplikat) {
                $v->errors()->add('bulan', 'Data mutasi untuk periode dan wilayah ini sudah ada.');
            }
        }];
    }
}
