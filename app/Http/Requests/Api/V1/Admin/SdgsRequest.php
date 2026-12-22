<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'SdgsInput',
    required: ['skor'],
    properties: [
        new OA\Property(property: 'skor', description: 'Map nomor tujuan (1–18) => skor 0–100; null menghapus skor tujuan tsb', type: 'object',
            example: ['1' => 62.5, '2' => 80, '3' => 71.25, '18' => 55]),
    ]
)]
class SdgsRequest extends ApiRequest
{
    // input kosong dari form cms dianggap null (hapus/abaikan)
    protected function prepareForValidation(): void
    {
        $skor = $this->input('skor');
        if (is_array($skor)) {
            $this->merge(['skor' => array_map(fn ($v) => $v === '' ? null : $v, $skor)]);
        }
        parent::prepareForValidation();
    }

    public function rules(): array
    {
        return [
            'skor' => ['required', 'array', 'min:1', 'max:18'],
            'skor.*' => ['nullable', 'numeric', 'between:0,100'],
        ];
    }

    public function after(): array
    {
        return [function ($v) {
            foreach (array_keys((array) $this->input('skor', [])) as $k) {
                if (! ctype_digit((string) $k) || (int) $k < 1 || (int) $k > 18) {
                    $v->errors()->add('skor', 'Nomor tujuan SDGs harus 1 sampai 18.');
                    break;
                }
            }
        }];
    }
}
