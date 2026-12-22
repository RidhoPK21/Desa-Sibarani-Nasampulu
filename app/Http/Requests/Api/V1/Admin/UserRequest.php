<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UserInput',
    required: ['name', 'username', 'email', 'password', 'roles'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 150, example: 'Operator Desa'),
        new OA\Property(property: 'username', description: 'Huruf kecil, angka, titik, underscore, strip. Tidak bisa diubah setelah dibuat.', type: 'string', maxLength: 50, example: 'operator.desa'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'operator@sibaraninasampulu.desa.id'),
        new OA\Property(property: 'password', description: 'Wajib saat membuat; opsional saat ubah (reset password)', type: 'string', format: 'password', example: 'Operator#Desa2026'),
        new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'Operator#Desa2026'),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'string'), example: ['operator']),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ]
)]
class UserRequest extends ApiRequest
{
    protected array $booleanFields = ['is_active'];

    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $userId = $this->route('user')?->getKey();

        return [
            'name' => [$creating ? 'required' : 'sometimes', 'string', 'max:150'],
            'username' => $creating
                ? ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9._-]+$/', Rule::unique('users', 'username')]
                : ['prohibited'],
            'email' => [$creating ? 'required' : 'sometimes', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$creating ? 'required' : 'sometimes', 'string', 'confirmed', Password::defaults()],
            'roles' => [$creating ? 'required' : 'sometimes', 'array', 'min:1', 'max:5'],
            'roles.*' => ['string', 'distinct', Rule::exists('roles', 'name')->where('guard_name', 'web')],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        if ($this->has('username')) {
            $this->merge(['username' => mb_strtolower(trim((string) $this->input('username')))]);
        }
        if ($this->has('email')) {
            $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function messages(): array
    {
        return ['username.prohibited' => 'Username tidak dapat diubah.'];
    }
}
