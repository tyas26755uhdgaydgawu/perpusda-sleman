<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{
    /**
     * Daftar nama genre buku yang nyata dan masuk akal untuk perpustakaan.
     *
     * @var array<int, string>
     */
    public const NAMA_GENRE = [
        'Fiksi',
        'Nonfiksi',
        'Sejarah',
        'Sains',
        'Teknologi',
        'Biografi',
        'Pendidikan',
        'Agama',
        'Psikologi',
        'Bisnis',
        'Seni dan Desain',
        'Anak-Anak',
    ];

    /**
     * Define the model's default state.
     *
     * unique() menjamin tidak ada nama genre kembar dalam satu proses seeding
     * (batas aman: sebanyak isi NAMA_GENRE).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(self::NAMA_GENRE),
        ];
    }
}