<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisDokumenPpid;
use App\Http\Requests\Api\V1\ListRequest;
use Illuminate\Validation\Rule;

class DokumenPpidListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return [
            'jenis' => ['sometimes', Rule::enum(JenisDokumenPpid::class)],
            'tahun' => ['sometimes', 'integer', 'min:1945', 'max:2100'],
        ];
    }

    /** @return array{search: ?string, jenis: ?string, tahun: ?int} */
    public function filters(): array
    {
        $tahun = $this->validated('tahun');

        return ['search' => $this->search(), 'jenis' => $this->validated('jenis'), 'tahun' => $tahun ? (int) $tahun : null];
    }
}
