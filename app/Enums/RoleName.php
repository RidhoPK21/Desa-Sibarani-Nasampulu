<?php

namespace App\Enums;

enum RoleName: string
{
    use HasOptions;

    case SuperAdmin = 'super-admin';
    case Admin = 'admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin Desa',
            self::Operator => 'Operator',
        };
    }
}
