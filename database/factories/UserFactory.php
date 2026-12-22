<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName().fake()->numberBetween(1, 9999),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= 'Password#12345',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (User $user) {
            $user->username = mb_strtolower(preg_replace('/[^a-z0-9._-]/i', '', $user->username));
            $user->is_active ??= true;
        });
    }

    public function inactive(): static
    {
        return $this->afterMaking(fn (User $user) => $user->is_active = false);
    }
}
