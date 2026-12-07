<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        Artikel::truncate();

        $data = [
            [
                'judul'   => 'Seru Bareng Keluarga di Kolam Renang TASA',
                'isi'     => "Kolam Renang TASA menyediakan dua tipe kolam: kolam besar untuk remaja dan dewasa, serta kolam kecil yang aman untuk anak-anak.\n\nBagi anak usia dini yang belum bisa berenang, tersedia sewa ban berenang. Tim life guard dan standar P3K juga siap membantu agar kamu dan keluarga nyaman selama bermain di TASA.",
                'gambar'  => 'img/kolam-dewasa.jpg',
                'penulis' => 'Admin TASA',
            ],
            [
                'judul'   => 'Kegiatan Akhir Pekan #SabtuDiTASA',
                'isi'     => "Setiap akhir pekan TASA menjadi pusat aktivitas komunitas, mulai dari kelas Pound Fit, Yoga, aerobik, sampai kelas kreativitas.\n\nPantau terus informasi kegiatan terbaru melalui Instagram @kolamtasa.",
                'gambar'  => 'img/event-senam.jpg',
                'penulis' => 'Admin TASA',
            ],
            [
                'judul'   => 'Garden Party Wedding di TASA',
                'isi'     => "TASA menawarkan konsep pernikahan Garden Party dengan area outdoor dan indoor yang dikelilingi ruang terbuka hijau.\n\nPaket yang tersedia mencakup venue, catering, dekorasi, hingga event organizer. Hubungi kami untuk informasi lebih lanjut.",
                'gambar'  => 'img/wedding-garden.jpg',
                'penulis' => 'Admin TASA',
            ],
            [
                'judul'   => 'Hidroterapi di TASA: Gerak Ringan di Dalam Air',
                'isi'     => "Air menopang sebagian berat badan sehingga gerakan terasa lebih ringan. Itulah alasan banyak orang memilih latihan peregangan dan penguatan di dalam kolam.\n\nTASA membuka kelas hidroterapi di pagi hari, mulai dari kelas umum, kelas khusus perempuan, sampai kelompok kecil dengan pendampingan lebih dekat. Peserta didampingi pendamping selama satu jam setiap sesi.",
                'gambar'  => 'img/hidroterapi-ibu.jpg',
                'penulis' => 'Admin TASA',
            ],
            [
                'judul'   => 'Kenalkan Anak pada Air Lewat Les Renang',
                'isi'     => "Les renang TASA dipandu coach bersertifikasi untuk anak usia 1 sampai 10 tahun. Satu paket terdiri dari 4 pertemuan dengan jadwal dua kali seminggu, dan tiap sesi berlangsung 60 menit.\n\nBiaya paket sudah termasuk tiket masuk murid dan satu pendamping, jadi orang tua bisa ikut menemani anak belajar.",
                'gambar'  => 'img/les-renang-anak.jpg',
                'penulis' => 'Admin TASA',
            ],
            [
                'judul'   => 'Bermain dan Belajar Bersama Sekolah Cita Pelangi',
                'isi'     => "Sekolah Cita Pelangi berada di kawasan hijau TASA dan menerima anak usia dini, mulai dari kelompok bermain sampai taman kanak-kanak.\n\nPembelajaran dibuat aktif dan menyenangkan agar anak tumbuh kreatif, eksploratif, dan berbudi pekerti.",
                'gambar'  => 'img/cita-pelangi-2.jpg',
                'penulis' => 'Admin TASA',
            ],
        ];

        foreach ($data as $item) {
            $item['slug'] = Artikel::buatSlug($item['judul']);
            Artikel::create($item);
        }
    }
}
