<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

// base form request api: otorisasi ditangani middleware permission di route, di sini hanya validasi
abstract class ApiRequest extends FormRequest
{
    /** @var list<string> field boolean yang dinormalisasi dari "true"/"false"/"1"/"0" (multipart mengirim string) */
    protected array $booleanFields = [];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];
        foreach ($this->booleanFields as $field) {
            if ($this->has($field)) {
                $value = filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($value !== null) {
                    $normalized[$field] = $value;
                }
            }
        }
        $this->merge($normalized);
    }

    /** @return list<string> */
    protected function imageRules(bool $required = false): array
    {
        $max = config('desa.upload.image_max_dimension');

        return [
            $required ? 'required' : 'nullable',
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.config('desa.upload.image_max_kb'),
            "dimensions:max_width={$max},max_height={$max}",
        ];
    }
}
