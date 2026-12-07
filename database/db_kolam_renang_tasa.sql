
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_kolam_renang_tasa` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_kolam_renang_tasa`;
DROP TABLE IF EXISTS `artikel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artikel` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `penulis` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikel_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `artikel` WRITE;
/*!40000 ALTER TABLE `artikel` DISABLE KEYS */;
INSERT INTO `artikel` VALUES
(1,'Seru Bareng Keluarga di Kolam Renang TASA','seru-bareng-keluarga-di-kolam-renang-tasa','Kolam Renang TASA menyediakan dua tipe kolam: kolam besar untuk remaja dan dewasa, serta kolam kecil yang aman untuk anak-anak.\n\nBagi anak usia dini yang belum bisa berenang, tersedia sewa ban berenang. Tim life guard dan standar P3K juga siap membantu agar kamu dan keluarga nyaman selama bermain di TASA.','img/kolam-dewasa.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(2,'Kegiatan Akhir Pekan #SabtuDiTASA','kegiatan-akhir-pekan-sabtuditasa','Setiap akhir pekan TASA menjadi pusat aktivitas komunitas, mulai dari kelas Pound Fit, Yoga, aerobik, sampai kelas kreativitas.\n\nPantau terus informasi kegiatan terbaru melalui Instagram @kolamtasa.','img/event-senam.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(3,'Garden Party Wedding di TASA','garden-party-wedding-di-tasa','TASA menawarkan konsep pernikahan Garden Party dengan area outdoor dan indoor yang dikelilingi ruang terbuka hijau.\n\nPaket yang tersedia mencakup venue, catering, dekorasi, hingga event organizer. Hubungi kami untuk informasi lebih lanjut.','img/wedding-garden.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(4,'Hidroterapi di TASA: Gerak Ringan di Dalam Air','hidroterapi-di-tasa-gerak-ringan-di-dalam-air','Air menopang sebagian berat badan sehingga gerakan terasa lebih ringan. Itulah alasan banyak orang memilih latihan peregangan dan penguatan di dalam kolam.\n\nTASA membuka kelas hidroterapi di pagi hari, mulai dari kelas umum, kelas khusus perempuan, sampai kelompok kecil dengan pendampingan lebih dekat. Peserta didampingi pendamping selama satu jam setiap sesi.','img/hidroterapi-ibu.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(5,'Kenalkan Anak pada Air Lewat Les Renang','kenalkan-anak-pada-air-lewat-les-renang','Les renang TASA dipandu coach bersertifikasi untuk anak usia 1 sampai 10 tahun. Satu paket terdiri dari 4 pertemuan dengan jadwal dua kali seminggu, dan tiap sesi berlangsung 60 menit.\n\nBiaya paket sudah termasuk tiket masuk murid dan satu pendamping, jadi orang tua bisa ikut menemani anak belajar.','img/les-renang-anak.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(6,'Bermain dan Belajar Bersama Sekolah Cita Pelangi','bermain-dan-belajar-bersama-sekolah-cita-pelangi','Sekolah Cita Pelangi berada di kawasan hijau TASA dan menerima anak usia dini, mulai dari kelompok bermain sampai taman kanak-kanak.\n\nPembelajaran dibuat aktif dan menyenangkan agar anak tumbuh kreatif, eksploratif, dan berbudi pekerti.','img/cita-pelangi-2.jpg','Admin TASA','2026-12-07 03:55:32','2026-12-07 03:55:32');
/*!40000 ALTER TABLE `artikel` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `galeri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeri` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `galeri` WRITE;
/*!40000 ALTER TABLE `galeri` DISABLE KEYS */;
INSERT INTO `galeri` VALUES
(1,'Kolam Renang Remaja & Dewasa','Kolam luas dengan kedalaman landai hingga 2 meter','img/kolam-dewasa.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(2,'Kolam Anak-anak','Kolam dangkal 60 cm yang aman untuk si kecil','img/kolam-anak.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(3,'Suasana Kolam Pagi Hari','Air jernih dan udara sejuk di kawasan TASA','img/kolam-besar-biru.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(4,'Taman & Area Kolam','Area santai dengan meja dan kursi di tepi kolam','img/taman-area-kolam.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(5,'Taman Rindang','Jalan setapak teduh di bawah pepohonan','img/taman-jalan.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(6,'Area Bermain Keluarga','Ruang terbuka hijau untuk anak dan keluarga','img/taman-bermain.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(7,'Pondok Santai','Pondok dan payung untuk bersantai bersama keluarga','img/taman-pondok.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(8,'Kursi Taman di Tepi Kolam','Spot santai dengan pemandangan kolam dan pohon palem','img/taman-kursi-kolam.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(9,'Hidroterapi Pagi','Latihan gerak ringan di air bersama pendamping','img/hidroterapi-noodle.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(10,'Senam Air Bersama','Kelas pagi yang seru dan menyehatkan','img/senam-air-instruktur.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(11,'Senam Air Berkelompok','Kegiatan komunitas di kolam TASA','img/senam-air-group.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(12,'Les Renang Anak','Belajar akrab dengan air bersama coach','img/les-renang-anak.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(13,'Pentas Murid Cita Pelangi','Keceriaan murid dalam kegiatan sekolah','img/cita-pelangi-1.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(14,'Sekolah Cita Pelangi','Bringing colors to your child\'s life','img/logo-cita-pelangi.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(15,'Kegiatan #SabtuDiTASA','Senam dan aktivitas komunitas akhir pekan','img/event-senam.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(16,'Garden Wedding','Akad di area garden yang asri','img/wedding-akad-garden.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(17,'Dekorasi Pelaminan','Dekorasi pelaminan outdoor yang elegan','img/wedding-pelaminan-biru.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(18,'Pelaminan Outdoor','Panggung pelaminan di tengah taman','img/wedding-panggung-outdoor.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(19,'Lamaran & Acara Keluarga','Ruang indoor untuk lamaran dan acara intim','img/lamaran-engagement.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(20,'Bangunan Ruang TASA','Teras bangunan klasik di area TASA','img/bangunan-ruang-tasa-2.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(21,'Menu Mi Ayam & Camilan','Santap santai di cafe taman','img/menu-mi-ayam.jpg','2026-12-07 03:55:32','2026-12-07 03:55:32');
/*!40000 ALTER TABLE `galeri` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kolam_renang_tasa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kolam_renang_tasa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `jam_operasional` varchar(255) NOT NULL DEFAULT '07:00 - 17:30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kolam_renang_tasa` WRITE;
/*!40000 ALTER TABLE `kolam_renang_tasa` DISABLE KEYS */;
INSERT INTO `kolam_renang_tasa` VALUES
(1,'Tiket Masuk Weekday','TASA Club / Renang','Tiket hari biasa. Kolam berenang keluarga dengan dua tipe kolam. Kolam besar dengan kedalaman 2 meter dan kolam kecil 50 cm.',20000,'img/kolam-dewasa.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(2,'Tiket Masuk Weekend','TASA Club / Renang','Tiket hari libur dan weekend. Kolam renang remaja & dewasa dan kolam renang anak-anak',25000,'img/kolam-besar-biru.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(3,'Club Berenang Anak','TASA Club / Renang','Ikutkan kursus renang dengan Coach bersertifikat dari TASA',550000,'img/les-renang-anak.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(4,'Paket Nikahan (Wedding Venue)','Nikahan di TASA','One-stop wedding partner berkonsep Garden Party outdoor & indoor. Paket lengkap venue, catering, dekorasi, hingga EO.',60000000,'img/wedding-akad-garden.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(5,'Ruang TASA / Cottage & Lamaran','Nikahan di TASA','Venue intimate event untuk acara lamaran, akrab keluarga, syukuran, atau ulang tahun di area cottage terbuka hijau.',20000000,'img/lamaran-engagement.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(6,'Restoran TASA','Restoran & Cafe','Restoran bersuasana nyaman menyajikan menu masakan nostalgia, aneka makanan cepat saji, dan minuman segar.',20000,'img/resto.jpeg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(7,'Cafe & Santai Taman Rindang','Restoran & Cafe','Area outdoor sejuk di bawah pepohonan rindang. Cocok untuk nongkrong santai menikmati mi ayam, kopi, dan camilan.',15000,'img/menu-mi-ayam.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(8,'Sekolah Cita Pelangi (TK)','Sekolah Cita Pelangi','Sekolah Taman Kanak-Kanak (TK) berkonsep pembelajaran aktif (active learning) yang menyatu dengan alam.',2000000,'img/cita-pelangi-1.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(9,'Sekolah Cita Pelangi (KB / Playgroup)','Sekolah Cita Pelangi','Kelompok Bermain anak usia dini yang berfokus pada tumbuh kembang kecerdasan dan interaksi sosial anak.',1500000,'img/cita-pelangi-2.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(10,'Kegiatan Event (#SabtuDiTASA)','Kegiatan Event','Pusat aktivitas komunitas setiap akhir pekan seperti kelas Pound Fit, Yoga, aerobik, dan kelas kreativitas.',40000,'img/event-senam.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(11,'Taman Asri & Area Bermain','Fasilitas Umum','Ruang terbuka hijau Pamulang yang ramah anak dan keluarga untuk bersantai di sekitar area kompleks TASA.',0,'img/taman-bermain.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(12,'Sewa Tempat & Partnership Event','Kegiatan Event','Layanan sewa tempat untuk acara khusus, reuni, bazar, pameran, maupun kegiatan kolaborasi instansi/brand.',500000,'img/taman-area-kolam.jpg','07:00 - 17:30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(13,'Les Renang Rumbul Club (Usia 1-3 Tahun)','Les Renang','Kelas pengenalan air untuk balita 1-3 tahun bersama coach bersertifikasi. Satu paket 4 pertemuan (2x seminggu), 60 menit per sesi, sudah termasuk tiket masuk murid dan 1 pendamping.',500000,'img/les-renang-anak.jpg','08.00 / 09.00 / 15.00 / 16.00','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(14,'Les Renang Kids Swimming (Usia 4-10 Tahun)','Les Renang','Belajar berenang dari dasar untuk anak usia 4-10 tahun bersama coach bersertifikasi. Satu paket 4 pertemuan (2x seminggu), 60 menit per sesi, sudah termasuk tiket masuk murid dan 1 pendamping.',620000,'img/kolam-anak.jpg','08.00 / 09.00 / 15.00 / 16.00','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(15,'Hidroterapi Umum','Hidroterapi','Kelas pagi terbuka untuk umum (laki-laki dan perempuan). Datang dan bayar per pertemuan tanpa paket. Latihan gerak ringan di air bersama pendamping, sudah termasuk tiket masuk peserta.',25000,'img/hidroterapi-noodle.jpg','Pagi 07.00-08.00','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(16,'Hidro4Woman (Khusus Perempuan)','Hidroterapi','Hidroterapi khusus perempuan, dua sesi di pagi yang sama. Paket 4 pertemuan, setara Rp 45.000 per pertemuan.',180000,'img/hidroterapi-ibu.jpg','07.00-08.00 / 08.30-09.30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(17,'Hidroterapi Khusus','Hidroterapi','Kelompok kecil dengan pendampingan lebih dekat untuk laki-laki dan perempuan. Paket 4 pertemuan, setara Rp 140.000 per pertemuan.',560000,'img/senam-air-instruktur.jpg','06.30-07.30','2026-12-07 03:55:32','2026-12-07 03:55:32'),
(18,'Hidroterapi Khusus Perempuan','Hidroterapi','Kelompok khusus perempuan dengan program 4 pertemuan, setara Rp 93.750 per pertemuan.',375000,'img/senam-air-kolam.jpg','07.00-08.00 / 08.30-09.30','2026-12-07 03:55:32','2026-12-07 03:55:32');
/*!40000 ALTER TABLE `kolam_renang_tasa` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_10_10_000000_create_kolam_renang_tasa_table',1),
(5,'2026_12_05_000001_create_artikel_table',1),
(6,'2026_12_05_000002_create_profil_perusahaan_table',1),
(7,'2026_12_05_000003_create_galeri_table',1),
(8,'2026_12_05_000004_create_pesan_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pesan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kontak` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pesan` WRITE;
/*!40000 ALTER TABLE `pesan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `profil_perusahaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_perusahaan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `jam_operasional` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `profil_perusahaan` WRITE;
/*!40000 ALTER TABLE `profil_perusahaan` DISABLE KEYS */;
INSERT INTO `profil_perusahaan` VALUES
(1,'Kolam Renang TASA','Senang, sehat, dan bahagia di TASA','(TASA Swimming Pool) di Pamulang, Tangerang Selatan, pertama kali didirikan pada tanggal 3 September 1997. Tempat rekreasi keluarga yang legendaris ini didirikan oleh mendiang Ria Natanagara br. Tobing, seorang perenang nasional Indonesia yang memiliki banyak prestasi. Hingga kini, tempat tersebut telah tumbuh menjadi ruang terbuka hijau dan destinasi rekreasi keluarga yang menyediakan fasilitas kolam renang, restoran, hingga kelas hidroterapi.','Menjadi ruang terbuka hijau dan destinasi rekreasi keluarga yang nyaman, aman, dan menyehatkan.','Menyediakan fasilitas kolam renang yang bersih dan aman.\nMenjaga kualitas air melalui pemantauan rutin setiap hari.\nMenghadirkan layanan keluarga: restoran, kegiatan komunitas, dan sekolah anak usia dini.','Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416','+62 819-4437-1997',NULL,'@kolamtasa','Senin-Minggu (07.00-17.30 WIB)','img/logotasa.png','2026-12-07 03:55:32','2026-12-07 03:55:32');
/*!40000 ALTER TABLE `profil_perusahaan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator TASA','admin@tasa.com',NULL,'$2y$12$Xp/Vr.T1hpZN9fyQO18X3OGakQO261CfRnvjPTypBN1aCbtAKChdK',NULL,'2026-12-07 03:55:32','2026-12-07 03:55:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

