<?php

namespace Database\Seeders;

use App\Models\SurveiPengaduan;
use Illuminate\Database\Seeder;

class SurveiPengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'nama' => 'Budi Pratama',
                'usia' => '20-25',
                'jenis_kelamin' => 'Laki-laki',
                'frekuensi_transportasi_laut' => 'Cukup Sering',
                'pernah_menggunakan_web' => 'Ya',
                'a1' => 5, 'a2' => 4, 'a3' => 5,
                'i1' => 5, 'i2' => 5, 'i3' => 4, 'i4' => 5,
                'c1' => 4, 'c2' => 5, 'c3' => 5, 'c4' => 4, 'c5' => 4,
                'v1' => 5, 'v2' => 4, 'v3' => 5, 'v4' => 5, 'v5' => 5,
                'saran_masukan' => 'Website sangat membantu, proses cari tiket kapal jadi jauh lebih cepat dibanding antre di loket.',
                'created_at' => now()->subDays(3)->setHour(10)->setMinute(15),
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'usia' => '26-30',
                'jenis_kelamin' => 'Perempuan',
                'frekuensi_transportasi_laut' => 'Sering',
                'pernah_menggunakan_web' => 'Ya',
                'a1' => 4, 'a2' => 4, 'a3' => 4,
                'i1' => 4, 'i2' => 4, 'i3' => 5, 'i4' => 4,
                'c1' => 4, 'c2' => 4, 'c3' => 4, 'c4' => 3, 'c5' => 4,
                'v1' => 4, 'v2' => 4, 'v3' => 4, 'v4' => 4, 'v5' => 4,
                'saran_masukan' => 'Mohon ditambah pilihan metode pembayaran e-wallet seperti GoPay/OVO agar makin praktis.',
                'created_at' => now()->subDays(2)->setHour(14)->setMinute(30),
            ],
            [
                'nama' => 'Ahmad Fauzi',
                'usia' => '>30',
                'jenis_kelamin' => 'Laki-laki',
                'frekuensi_transportasi_laut' => 'Sangat Sering',
                'pernah_menggunakan_web' => 'Ya',
                'a1' => 5, 'a2' => 5, 'a3' => 4,
                'i1' => 5, 'i2' => 5, 'i3' => 5, 'i4' => 5,
                'c1' => 5, 'c2' => 5, 'c3' => 5, 'c4' => 5, 'c5' => 5,
                'v1' => 5, 'v2' => 5, 'v3' => 5, 'v4' => 5, 'v5' => 5,
                'saran_masukan' => 'Pelayanan tiket agen Zainal mantap! Jadwal dan rute selalu akurat.',
                'created_at' => now()->subDays(1)->setHour(9)->setMinute(45),
            ],
            [
                'nama' => 'Rina Andriani',
                'usia' => '<20',
                'jenis_kelamin' => 'Perempuan',
                'frekuensi_transportasi_laut' => 'Jarang',
                'pernah_menggunakan_web' => 'Tidak',
                'a1' => 3, 'a2' => 3, 'a3' => 4,
                'i1' => 4, 'i2' => 4, 'i3' => 3, 'i4' => 4,
                'c1' => 3, 'c2' => 3, 'c3' => 3, 'c4' => 3, 'c5' => 3,
                'v1' => 3, 'v2' => 3, 'v3' => 4, 'v4' => 3, 'v5' => 3,
                'saran_masukan' => 'Baru pertama kali lihat websitenya, tampilannya bagus dan semoga nanti ada info promo tiket mahasiswa.',
                'created_at' => now()->subHours(8),
            ],
            [
                'nama' => 'Hendro Wijaya',
                'usia' => '>30',
                'jenis_kelamin' => 'Laki-laki',
                'frekuensi_transportasi_laut' => 'Sangat Jarang',
                'pernah_menggunakan_web' => 'Tidak',
                'a1' => 2, 'a2' => 2, 'a3' => 3,
                'i1' => 3, 'i2' => 3, 'i3' => 3, 'i4' => 3,
                'c1' => 2, 'c2' => 3, 'c3' => 3, 'c4' => 3, 'c5' => 2,
                'v1' => 2, 'v2' => 2, 'v3' => 3, 'v4' => 2, 'v5' => 2,
                'saran_masukan' => 'Perlu sosialisasi lebih banyak di pelabuhan agar calon penumpang tahu ada website pemesanan resmi ini.',
                'created_at' => now()->subHours(2),
            ],
        ];

        foreach ($samples as $sample) {
            SurveiPengaduan::create($sample);
        }
    }
}
