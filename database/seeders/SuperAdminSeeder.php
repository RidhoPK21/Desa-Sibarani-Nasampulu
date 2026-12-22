<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// kredensial super-admin dibaca dari env, tidak pernah di-hardcode; bila password kosong dibuatkan acak dan ditampilkan sekali
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = mb_strtolower((string) env('SUPERADMIN_USERNAME', 'superadmin'));
        $email = mb_strtolower((string) env('SUPERADMIN_EMAIL', 'superadmin@example.com'));

        if (User::withTrashed()->where('username', $username)->exists()) {
            $this->command?->info("Super admin '{$username}' sudah ada, dilewati.");

            return;
        }

        $password = (string) env('SUPERADMIN_PASSWORD', '');
        $generated = $password === '';
        if ($generated) {
            $password = Str::password(16);
        }

        $user = new User(['name' => 'Super Admin', 'username' => $username, 'email' => $email, 'password' => $password]);
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();
        $user->assignRole(RoleName::SuperAdmin->value);

        $this->command?->warn("Super admin dibuat: {$username}".($generated ? " / password: {$password} (simpan & segera ganti)" : ''));
    }
}
