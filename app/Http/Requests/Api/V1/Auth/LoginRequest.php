<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginInput',
    required: ['login', 'password'],
    properties: [
        new OA\Property(property: 'login', description: 'Username atau email', type: 'string', example: 'superadmin'),
        new OA\Property(property: 'password', type: 'string', format: 'password', example: 'Rahasia#2026'),
        new OA\Property(property: 'device_name', description: 'Nama perangkat/klien, untuk penamaan token', type: 'string', example: 'cms-web'),
    ]
)]
class LoginRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ];
    }
}
