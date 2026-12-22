<?php

namespace App\Http\Requests\Api\V1\Public;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Services\Situs\PencarianService;
use Illuminate\Validation\Rule;

class PencarianRequest extends ApiRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['q' => trim((string) $this->query('q')), 'jenis' => array_filter(explode(',', (string) $this->query('jenis')))]);
    }

    public function rules(): array
    {
        return [
            'q' => ['required', 'string', 'min:3', 'max:100'],
            'jenis' => ['array'],
            'jenis.*' => [Rule::in(PencarianService::jenis())],
            'limit' => ['sometimes', 'integer', 'between:1,20'],
        ];
    }
}
