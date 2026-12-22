<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ListRequest;

// listing data infografis admin & query tahun publik
class InfografisListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return [
            'tahun' => ['sometimes', 'integer', 'between:2000,2100'],
            'dusun_id' => ['sometimes', 'uuid'],
        ];
    }

    /** @return array{tahun: ?int, dusun_id: ?string} */
    public function filters(): array
    {
        $tahun = $this->validated('tahun');

        return ['tahun' => $tahun === null ? null : (int) $tahun, 'dusun_id' => $this->validated('dusun_id')];
    }
}
