<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ListRequest;

class BeritaListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return ['status' => ['sometimes', 'in:published,draft']];
    }
}
