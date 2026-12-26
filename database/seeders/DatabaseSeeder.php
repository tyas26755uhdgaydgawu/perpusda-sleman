<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan mengikuti ketergantungan relasi: User -> Genre -> Buku.
     * Akun login default: putri@gmail.com / password (dari UserSeeder).
     */
    public function run(): void
    {
        // 1. User
        if (! User::where('email', 'putri@gmail.com')->exists()) {
            $this->call(UserSeeder::class);
        }

        // 2. Genre (data master)
        $genres = Genre::factory()->count(7)->create();

        // 3. Buku: 30 buku, 6 di antaranya tanpa cover.
        //    recycle() membuat semua buku hanya memakai $genres yang sudah ada.
        foreach (range(1, 6) as $ignored) {
            Buku::factory()->count(4)->recycle($genres)->create();
            Buku::factory()->tanpaCover()->recycle($genres)->create();
        }

        $this->buatFileCover();
    }

    /**
     * Membuat satu file cover polos (PNG) untuk setiap buku yang punya gambar_cover,
     * tanpa unduhan dan tanpa GD. Satu file hanya dipakai satu buku, sehingga
     * mengganti atau menghapus cover satu buku tidak memengaruhi buku lain.
     */
    private function buatFileCover(): void
    {
        $warna = [[56, 130, 180], [180, 100, 80], [90, 150, 110], [150, 110, 170], [200, 160, 70]];

        Buku::whereNotNull('gambar_cover')->get()->each(function (Buku $buku, int $i) use ($warna) {
            [$r, $g, $b] = $warna[$i % count($warna)];

            Storage::disk('public')->put($buku->gambar_cover, $this->pngPolos($r, $g, $b));
        });
    }

    private function pngPolos(int $r, int $g, int $b): string
    {
        $lebar = 30;
        $tinggi = 40;
        $data = str_repeat("\x00" . str_repeat(chr($r) . chr($g) . chr($b), $lebar), $tinggi);
        $chunk = fn (string $tipe, string $isi) => pack('N', strlen($isi)) . $tipe . $isi . pack('N', crc32($tipe . $isi));

        return "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', pack('NNCCCCC', $lebar, $tinggi, 8, 2, 0, 0, 0))
            . $chunk('IDAT', gzcompress($data))
            . $chunk('IEND', '');
    }
}