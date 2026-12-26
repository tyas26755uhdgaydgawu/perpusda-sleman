<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Akun demo yang sama dengan akun login pada UserSeeder.
     */
    public function akunDemo(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Putri',
            'email' => 'putri@gmail.com',
        ]);
    }

    /**
     * Sertakan data profil (tabel user_profiles) untuk user ini.
     */
    public function denganProfil(): static
    {
        return $this->has(UserProfile::factory(), 'userProfile');
    }
}