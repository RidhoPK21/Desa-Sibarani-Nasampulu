<?php

namespace App\Http\Resources\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9d7b1c2e-1111-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'name', type: 'string', example: 'Admin Desa'),
        new OA\Property(property: 'username', type: 'string', example: 'admin.desa'),
        new OA\Property(property: 'email', type: 'string', example: 'admin@sibaraninasampulu.desa.id'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'string'), example: ['admin']),
        new OA\Property(property: 'permissions', description: 'Hanya pada /auth/me', type: 'array', items: new OA\Items(type: 'string'), example: ['berita.view', 'berita.create']),
        new OA\Property(property: 'last_login_at', type: 'string', format: 'date-time', nullable: true, example: '2026-12-22T08:00:00+07:00'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-01T08:00:00+07:00'),
    ]
)]
/** @mixin User */
class UserResource extends JsonResource
{
    private bool $withPermissions = false;

    public function withPermissions(): self
    {
        $this->withPermissions = true;

        return $this;
    }

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'roles' => $this->whenLoaded('roles', fn () => $this->roles->pluck('name')),
            'permissions' => $this->when($this->withPermissions, fn () => $this->getAllPermissions()->pluck('name')->values()),
            'last_login_at' => $this->last_login_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
