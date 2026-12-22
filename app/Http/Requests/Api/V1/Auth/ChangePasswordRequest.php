<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rules\Password;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ChangePasswordInput',
    required: ['current_password', 'password', 'password_confirmation'],
    properties: [
        new OA\Property(property: 'current_password', type: 'string', format: 'password', example: 'Rahasia#2026'),
        new OA\Property(property: 'password', description: 'Min 10 karakter, huruf besar-kecil, angka, simbol', type: 'string', format: 'password', example: 'BaruLebih#Aman2027'),
        new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'BaruLebih#Aman2027'),
    ]
)]
class ChangePasswordRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:sanctum'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults()],
        ];
    }
}
