<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserProfile>
 */
class UserProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bio' => fake()->randomElement([
                'Pembaca aktif yang gemar meminjam buku di perpustakaan daerah.',
                'Mahasiswa yang rutin mencari referensi kuliah di perpustakaan.',
                'Pengunjung tetap Perpusda Sleman, suka novel dan buku sejarah.',
                'Penggemar buku sains populer dan biografi tokoh.',
            ]),
            'country' => 'Indonesia',
            'birth_date' => fake()->dateTimeBetween('-45 years', '-18 years')->format('Y-m-d'),
        ];
    }
}