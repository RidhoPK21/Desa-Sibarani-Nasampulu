<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ListRequest;

class ActivityLogListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return [
            'log_name' => ['sometimes', 'string', 'max:50'],
            'causer_id' => ['sometimes', 'uuid'],
            'dari' => ['sometimes', 'date_format:Y-m-d'],
            'sampai' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ];
    }
}
