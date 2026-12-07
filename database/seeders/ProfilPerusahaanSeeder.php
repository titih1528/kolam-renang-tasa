<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPerusahaan::truncate();

        ProfilPerusahaan::create([
            'nama_perusahaan' => 'Kolam Renang TASA',
            'tagline'         => 'Senang, sehat, dan bahagia di TASA',
            'deskripsi'       => '(TASA Swimming Pool) di Pamulang, Tangerang Selatan, pertama kali didirikan pada tanggal 3 September 1997. '
                . 'Tempat rekreasi keluarga yang legendaris ini didirikan oleh mendiang Ria Natanagara br. Tobing, seorang perenang nasional Indonesia yang memiliki banyak prestasi. '
                . 'Hingga kini, tempat tersebut telah tumbuh menjadi ruang terbuka hijau dan destinasi rekreasi keluarga yang menyediakan fasilitas kolam renang, restoran, hingga kelas hidroterapi.',
            'visi'            => 'Menjadi ruang terbuka hijau dan destinasi rekreasi keluarga yang nyaman, aman, dan menyehatkan.',
            'misi'            => "Menyediakan fasilitas kolam renang yang bersih dan aman.\nMenjaga kualitas air melalui pemantauan rutin setiap hari.\nMenghadirkan layanan keluarga: restoran, kegiatan komunitas, dan sekolah anak usia dini.",
            'alamat'          => 'Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416',
            'telepon'         => '+62 819-4437-1997',
            'email'           => null,
            'instagram'       => '@kolamtasa',
            'jam_operasional' => 'Senin-Minggu (07.00-17.30 WIB)',
            'logo'            => 'img/logotasa.png',
        ]);
    }
}
