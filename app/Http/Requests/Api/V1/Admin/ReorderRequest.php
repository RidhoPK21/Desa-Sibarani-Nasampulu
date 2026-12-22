<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;

// urutan baru untuk data ber-kolom "urutan"; nama tabel untuk cek exists diambil dari route default "reorder_table"
class ReorderRequest extends ApiRequest
{
    public function rules(): array
    {
        $table = (string) $this->route()->defaults['reorder_table'];

        return [
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['required', 'uuid', 'distinct', 'exists:'.$table.',id'],
        ];
    }
}
