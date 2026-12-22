<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Models\Stunting;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StuntingInput',
    required: ['tahun', 'jumlah_balita'],
    properties: [
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'dusun_id', description: 'Kosong = rekap tingkat desa', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'jumlah_balita', description: 'Balita yang diukur', type: 'integer', example: 120),
        new OA\Property(property: 'balita_stunting', type: 'integer', example: 14),
        new OA\Property(property: 'balita_wasting', type: 'integer', example: 5),
        new OA\Property(property: 'balita_underweight', type: 'integer', example: 9),
        new OA\Property(property: 'jumlah_baduta', type: 'integer', example: 48),
        new OA\Property(property: 'ibu_hamil', type: 'integer', example: 20),
        new OA\Property(property: 'ibu_hamil_kek', type: 'integer', example: 3),
        new OA\Property(property: 'keluarga_berisiko', description: 'Keluarga berisiko stunting', type: 'integer', example: 37),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true),
    ]
)]
class StuntingRequest extends ApiRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $angka = array_fill_keys(array_diff(Stunting::ANGKA, ['jumlah_balita']), ['sometimes', 'integer', 'min:0', 'max:1000000']);

        return [
            'tahun' => [$required, 'integer', 'between:2000,2100'],
            'dusun_id' => ['nullable', 'uuid', Rule::exists('dusun', 'id')],
            'jumlah_balita' => [$required, 'integer', 'min:0', 'max:1000000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ] + $angka;
    }

    // kombinasi tahun+dusun unik (termasuk rekap desa yang dusun_id-nya null) dan kasus tidak melebihi populasinya
    public function after(): array
    {
        return [function (Validator $v) {
            $current = $this->route('stunting');
            $get = fn (string $f) => $this->has($f) ? $this->input($f) : $current?->{$f};
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $duplikat = Stunting::query()->where('tahun', $get('tahun'))
                ->when($get('dusun_id'), fn ($q, $d) => $q->where('dusun_id', $d), fn ($q) => $q->whereNull('dusun_id'))
                ->when($current, fn ($q) => $q->whereKeyNot($current->getKey()))->exists();
            if ($duplikat) {
                $v->errors()->add('tahun', 'Data stunting untuk tahun dan wilayah ini sudah ada.');
            }
            foreach (['balita_stunting', 'balita_wasting', 'balita_underweight'] as $f) {
                if ((int) $get($f) > (int) $get('jumlah_balita')) {
                    $v->errors()->add($f, 'Tidak boleh melebihi jumlah balita.');
                }
            }
            if ((int) $get('ibu_hamil_kek') > (int) $get('ibu_hamil')) {
                $v->errors()->add('ibu_hamil_kek', 'Tidak boleh melebihi jumlah ibu hamil.');
            }
        }];
    }
}
