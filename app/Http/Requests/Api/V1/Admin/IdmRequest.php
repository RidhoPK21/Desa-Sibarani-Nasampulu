<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'IdmInput',
    required: ['tahun', 'skor_iks', 'skor_ike', 'skor_ikl'],
    description: 'skor_idm (rata-rata 3 indeks) dan status dihitung otomatis sesuai ambang Kemendesa.',
    properties: [
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'skor_iks', description: 'Indeks Ketahanan Sosial (0-1)', type: 'number', example: 0.7543),
        new OA\Property(property: 'skor_ike', description: 'Indeks Ketahanan Ekonomi (0-1)', type: 'number', example: 0.6012),
        new OA\Property(property: 'skor_ikl', description: 'Indeks Ketahanan Lingkungan (0-1)', type: 'number', example: 0.6667),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: 'Hasil pemutakhiran IDM 2026'),
    ]
)]
class IdmRequest extends ApiRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $score = [$required, 'numeric', 'min:0', 'max:1', 'decimal:0,4'];

        return [
            'tahun' => [$required, 'integer', 'min:2015', 'max:'.(now()->year + 1), Rule::unique('idm', 'tahun')->ignore($this->route('idm'))],
            'skor_iks' => $score,
            'skor_ike' => $score,
            'skor_ikl' => $score,
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return ['tahun.unique' => 'Data IDM untuk tahun ini sudah ada.'];
    }
}
