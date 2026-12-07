<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KolamRenangTasa;

class KolamRenangTasaSeeder extends Seeder
{
    public function run()
    {
        // Bersihkan data lama
        KolamRenangTasa::truncate();

        $data = [
            // 1. Tiket Harian Weekday
            [
                'nama' => 'Tiket Masuk Weekday',
                'deskripsi' => 'Tiket hari biasa. Kolam berenang keluarga dengan dua tipe kolam. Kolam besar dengan kedalaman 2 meter dan kolam kecil 50 cm.',
                'kategori' => 'TASA Club / Renang',
                'harga' => 20000,
                'foto' => 'img/kolam-dewasa.jpg'
            ],
            // 2. Tiket Weekend
            [
                'nama' => 'Tiket Masuk Weekend',
                'deskripsi' => 'Tiket hari libur dan weekend. Kolam renang remaja & dewasa dan kolam renang anak-anak',
                'kategori' => 'TASA Club / Renang',
                'harga' => 25000,
                'foto' => 'img/kolam-besar-biru.jpg'
            ],
            // 3. Les Renang Anak & Hidroterapi
            [
                'nama' => 'Club Berenang Anak',
                'deskripsi' => 'Ikutkan kursus renang dengan Coach bersertifikat dari TASA',
                'kategori' => 'TASA Club / Renang',
                'harga' => 550000,
                'foto' => 'img/les-renang-anak.jpg'
            ],
            // 4. Nikahan di TASA
            [
                'nama' => 'Paket Nikahan (Wedding Venue)',
                'deskripsi' => 'One-stop wedding partner berkonsep Garden Party outdoor & indoor. Paket lengkap venue, catering, dekorasi, hingga EO.',
                'kategori' => 'Nikahan di TASA',
                'harga' => 60000000,
                'foto' => 'img/wedding-akad-garden.jpg'
            ],
            // 5. Intimate Event / Lamaran
            [
                'nama' => 'Ruang TASA / Cottage & Lamaran',
                'deskripsi' => 'Venue intimate event untuk acara lamaran, akrab keluarga, syukuran, atau ulang tahun di area cottage terbuka hijau.',
                'kategori' => 'Nikahan di TASA',
                'harga' => 20000000,
                'foto' => 'img/lamaran-engagement.jpg'
            ],
            // 6. Restoran TASA
            [
                'nama' => 'Restoran TASA',
                'deskripsi' => 'Restoran bersuasana nyaman menyajikan menu masakan nostalgia, aneka makanan cepat saji, dan minuman segar.',
                'kategori' => 'Restoran & Cafe',
                'harga' => 20000,
                'foto' => 'img/resto.jpeg'
            ],
            // 7. Cafe & Taman Rindang
            [
                'nama' => 'Cafe & Santai Taman Rindang',
                'deskripsi' => 'Area outdoor sejuk di bawah pepohonan rindang. Cocok untuk nongkrong santai menikmati mi ayam, kopi, dan camilan.',
                'kategori' => 'Restoran & Cafe',
                'harga' => 15000,
                'foto' => 'img/menu-mi-ayam.jpg'
            ],
            // 8. Sekolah Cita Pelangi (TK)
            [
                'nama' => 'Sekolah Cita Pelangi (TK)',
                'deskripsi' => 'Sekolah Taman Kanak-Kanak (TK) berkonsep pembelajaran aktif (active learning) yang menyatu dengan alam.',
                'kategori' => 'Sekolah Cita Pelangi',
                'harga' => 2000000,
                'foto' => 'img/cita-pelangi-1.jpg'
            ],
            // 9. Sekolah Cita Pelangi (Kelompok Bermain)
            [
                'nama' => 'Sekolah Cita Pelangi (KB / Playgroup)',
                'deskripsi' => 'Kelompok Bermain anak usia dini yang berfokus pada tumbuh kembang kecerdasan dan interaksi sosial anak.',
                'kategori' => 'Sekolah Cita Pelangi',
                'harga' => 1500000,
                'foto' => 'img/cita-pelangi-2.jpg'
            ],
            // 10. Kegiatan Event (#SabtuDiTASA)
            [
                'nama' => 'Kegiatan Event (#SabtuDiTASA)',
                'deskripsi' => 'Pusat aktivitas komunitas setiap akhir pekan seperti kelas Pound Fit, Yoga, aerobik, dan kelas kreativitas.',
                'kategori' => 'Kegiatan Event',
                'harga' => 40000,
                'foto' => 'img/event-senam.jpg'
            ],
            // 11. Taman Publik Pamulang
            [
                'nama' => 'Taman Asri & Area Bermain',
                'deskripsi' => 'Ruang terbuka hijau Pamulang yang ramah anak dan keluarga untuk bersantai di sekitar area kompleks TASA.',
                'kategori' => 'Fasilitas Umum',
                'harga' => 0,
                'foto' => 'img/taman-bermain.jpg'
            ],
            // 12. Sewa Tempat / Partnership Event
            [
                'nama' => 'Sewa Tempat & Partnership Event',
                'deskripsi' => 'Layanan sewa tempat untuk acara khusus, reuni, bazar, pameran, maupun kegiatan kolaborasi instansi/brand.',
                'kategori' => 'Kegiatan Event',
                'harga' => 500000,
                'foto' => 'img/taman-area-kolam.jpg'
            ],

            // 13-14. Les Renang Anak (tambahan)
            [
                'nama' => 'Les Renang Rumbul Club (Usia 1-3 Tahun)',
                'deskripsi' => 'Kelas pengenalan air untuk balita 1-3 tahun bersama coach bersertifikasi. Satu paket 4 pertemuan (2x seminggu), 60 menit per sesi, sudah termasuk tiket masuk murid dan 1 pendamping.',
                'kategori' => 'Les Renang',
                'harga' => 500000,
                'jam_operasional' => '08.00 / 09.00 / 15.00 / 16.00',
                'foto' => 'img/les-renang-anak.jpg'
            ],
            [
                'nama' => 'Les Renang Kids Swimming (Usia 4-10 Tahun)',
                'deskripsi' => 'Belajar berenang dari dasar untuk anak usia 4-10 tahun bersama coach bersertifikasi. Satu paket 4 pertemuan (2x seminggu), 60 menit per sesi, sudah termasuk tiket masuk murid dan 1 pendamping.',
                'kategori' => 'Les Renang',
                'harga' => 620000,
                'jam_operasional' => '08.00 / 09.00 / 15.00 / 16.00',
                'foto' => 'img/kolam-anak.jpg'
            ],
            // 15-18. Hidroterapi (tambahan)
            [
                'nama' => 'Hidroterapi Umum',
                'deskripsi' => 'Kelas pagi terbuka untuk umum (laki-laki dan perempuan). Datang dan bayar per pertemuan tanpa paket. Latihan gerak ringan di air bersama pendamping, sudah termasuk tiket masuk peserta.',
                'kategori' => 'Hidroterapi',
                'harga' => 25000,
                'jam_operasional' => 'Pagi 07.00-08.00',
                'foto' => 'img/hidroterapi-noodle.jpg'
            ],
            [
                'nama' => 'Hidro4Woman (Khusus Perempuan)',
                'deskripsi' => 'Hidroterapi khusus perempuan, dua sesi di pagi yang sama. Paket 4 pertemuan, setara Rp 45.000 per pertemuan.',
                'kategori' => 'Hidroterapi',
                'harga' => 180000,
                'jam_operasional' => '07.00-08.00 / 08.30-09.30',
                'foto' => 'img/hidroterapi-ibu.jpg'
            ],
            [
                'nama' => 'Hidroterapi Khusus',
                'deskripsi' => 'Kelompok kecil dengan pendampingan lebih dekat untuk laki-laki dan perempuan. Paket 4 pertemuan, setara Rp 140.000 per pertemuan.',
                'kategori' => 'Hidroterapi',
                'harga' => 560000,
                'jam_operasional' => '06.30-07.30',
                'foto' => 'img/senam-air-instruktur.jpg'
            ],
            [
                'nama' => 'Hidroterapi Khusus Perempuan',
                'deskripsi' => 'Kelompok khusus perempuan dengan program 4 pertemuan, setara Rp 93.750 per pertemuan.',
                'kategori' => 'Hidroterapi',
                'harga' => 375000,
                'jam_operasional' => '07.00-08.00 / 08.30-09.30',
                'foto' => 'img/senam-air-kolam.jpg'
            ],
        ];

        foreach ($data as $item) {
            KolamRenangTasa::create($item);
        }
    }
}