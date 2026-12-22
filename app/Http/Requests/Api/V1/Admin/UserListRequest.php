<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ListRequest;
use Illuminate\Validation\Rule;

class UserListRequest extends ListRequest
{
    protected array $booleanFields = ['is_active'];

    protected function filterRules(): array
    {
        return [
            'role' => ['sometimes', 'string', Rule::exists('roles', 'name')],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array{search: ?string, role: ?string, is_active: ?bool} */
    public function filters(): array
    {
        return ['search' => $this->search(), 'role' => $this->validated('role'), 'is_active' => $this->validated('is_active')];
    }
}
