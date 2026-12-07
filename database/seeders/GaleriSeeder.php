<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        Galeri::truncate();

        $data = [
            ['Kolam Renang Remaja & Dewasa', 'Kolam luas dengan kedalaman landai hingga 2 meter',   'kolam-dewasa'],
            ['Kolam Anak-anak',              'Kolam dangkal 60 cm yang aman untuk si kecil',        'kolam-anak'],
            ['Suasana Kolam Pagi Hari',      'Air jernih dan udara sejuk di kawasan TASA',          'kolam-besar-biru'],
            ['Taman & Area Kolam',           'Area santai dengan meja dan kursi di tepi kolam',     'taman-area-kolam'],
            ['Taman Rindang',                'Jalan setapak teduh di bawah pepohonan',              'taman-jalan'],
            ['Area Bermain Keluarga',        'Ruang terbuka hijau untuk anak dan keluarga',         'taman-bermain'],
            ['Pondok Santai',                'Pondok dan payung untuk bersantai bersama keluarga',  'taman-pondok'],
            ['Kursi Taman di Tepi Kolam',    'Spot santai dengan pemandangan kolam dan pohon palem','taman-kursi-kolam'],
            ['Hidroterapi Pagi',             'Latihan gerak ringan di air bersama pendamping',      'hidroterapi-noodle'],
            ['Senam Air Bersama',            'Kelas pagi yang seru dan menyehatkan',                'senam-air-instruktur'],
            ['Senam Air Berkelompok',        'Kegiatan komunitas di kolam TASA',                    'senam-air-group'],
            ['Les Renang Anak',              'Belajar akrab dengan air bersama coach',              'les-renang-anak'],
            ['Pentas Murid Cita Pelangi',    'Keceriaan murid dalam kegiatan sekolah',              'cita-pelangi-1'],
            ['Sekolah Cita Pelangi',         'Bringing colors to your child\'s life',               'logo-cita-pelangi'],
            ['Kegiatan #SabtuDiTASA',        'Senam dan aktivitas komunitas akhir pekan',           'event-senam'],
            ['Garden Wedding',               'Akad di area garden yang asri',                       'wedding-akad-garden'],
            ['Dekorasi Pelaminan',           'Dekorasi pelaminan outdoor yang elegan',              'wedding-pelaminan-biru'],
            ['Pelaminan Outdoor',            'Panggung pelaminan di tengah taman',                  'wedding-panggung-outdoor'],
            ['Lamaran & Acara Keluarga',     'Ruang indoor untuk lamaran dan acara intim',          'lamaran-engagement'],
            ['Bangunan Ruang TASA',          'Teras bangunan klasik di area TASA',                  'bangunan-ruang-tasa-2'],
            ['Menu Mi Ayam & Camilan',       'Santap santai di cafe taman',                         'menu-mi-ayam'],
        ];

        foreach ($data as [$judul, $deskripsi, $gambar]) {
            Galeri::create([
                'judul'     => $judul,
                'deskripsi' => $deskripsi,
                'gambar'    => 'img/' . $gambar . '.jpg',
            ]);
        }
    }
}
