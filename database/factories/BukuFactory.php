<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /** @var array<int, string> */
    private const JUDUL_AWAL = [
        'Jejak', 'Rahasia', 'Catatan', 'Pengantar', 'Panduan', 'Kisah',
        'Dunia', 'Seni', 'Perjalanan', 'Warisan', 'Cerita', 'Dasar-Dasar',
    ];

    /** @var array<int, string> */
    private const JUDUL_AKHIR = [
        'Sang Penjelajah', 'Bumi Nusantara', 'Kota Tua', 'Ilmu Pengetahuan',
        'Teknologi Digital', 'Kehidupan Desa', 'Budaya Jawa', 'Sejarah Kerajaan',
        'Hujan dan Senja', 'Pendidikan Anak', 'Dunia Bisnis', 'Tokoh Bangsa',
    ];

    /** @var array<int, string> */
    private const DESKRIPSI = [
        'Buku ini mengajak pembaca memahami topiknya dengan bahasa yang ringan dan mudah diikuti.',
        'Disusun dari pengalaman penulis selama bertahun-tahun, lengkap dengan contoh yang dekat dengan keseharian.',
        'Cocok dibaca pelajar, mahasiswa, maupun pembaca umum yang ingin menambah wawasan.',
        'Setiap bab dirangkai berurutan sehingga mudah dipelajari dari awal sampai akhir.',
        'Kisahnya mengalir hangat dan meninggalkan kesan mendalam bagi pembacanya.',
        'Memadukan fakta, cerita, dan sudut pandang baru yang menarik untuk didiskusikan.',
        'Menjadi bacaan pendamping yang layak dipinjam di perpustakaan daerah.',
        'Dilengkapi ringkasan di setiap akhir bab untuk membantu pembaca mengingat poin penting.',
    ];

    /**
     * Define the model's default state.
     *
     * genre_id diambil dari Genre yang sudah ada (atau dari koleksi recycle()).
     * Genre baru hanya dibuat sebagai fallback ketika tabel genres masih kosong.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genre = $this->getRandomRecycledModel(Genre::class)
            ?? Genre::query()->inRandomOrder()->first();

        $jumlahAkhir = count(self::JUDUL_AKHIR);
        $nomor = fake()->unique()->numberBetween(0, count(self::JUDUL_AWAL) * $jumlahAkhir - 1);

        return [
            'judul' => self::JUDUL_AWAL[intdiv($nomor, $jumlahAkhir)] . ' ' . self::JUDUL_AKHIR[$nomor % $jumlahAkhir],
            'deskripsi' => implode(' ', fake()->randomElements(self::DESKRIPSI, 2)),
            // Kelipatan 5.000 pada rentang 25.000 sampai 250.000
            'harga' => fake()->numberBetween(5, 50) * 5000,
            'genre_id' => $genre?->getKey() ?? Genre::factory(),
            // Path unik per buku; file-nya dibuat oleh DatabaseSeeder (tanpa unduhan/fake()->image()).
            'gambar_cover' => 'buku/cover/seed-' . Str::uuid() . '.png',
        ];
    }

    /**
     * Buku tanpa cover: kartu menampilkan placeholder dan tombol unduh menghasilkan 404.
     */
    public function tanpaCover(): static
    {
        return $this->state(fn (array $attributes) => [
            'gambar_cover' => null,
        ]);
    }
}