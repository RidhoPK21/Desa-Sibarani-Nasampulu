<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ListRequest;

class TahunListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return ['tahun' => ['sometimes', 'integer', 'min:1945', 'max:2100']];
    }

    public function tahun(): ?int
    {
        $tahun = $this->validated('tahun');

        return $tahun ? (int) $tahun : null;
    }
}
