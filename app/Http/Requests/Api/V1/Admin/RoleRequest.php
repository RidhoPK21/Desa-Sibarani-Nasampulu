<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RoleInput',
    required: ['name', 'permissions'],
    properties: [
        new OA\Property(property: 'name', description: 'Huruf kecil dan strip', type: 'string', maxLength: 50, example: 'redaktur'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Mengelola berita dan kegiatan'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'string'), example: ['dashboard.view', 'berita.view', 'berita.create', 'berita.update', 'berita.publish']),
    ]
)]
class RoleRequest extends ApiRequest
{
    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'name' => [$creating ? 'required' : 'sometimes', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($this->route('role'))],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => [$creating ? 'required' : 'sometimes', 'array'],
            'permissions.*' => ['string', 'distinct', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ];
    }
}
