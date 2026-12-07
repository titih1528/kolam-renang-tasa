# Kolam Renang TASA - Company Profile + Backend Admin (Laravel)

Website company profile Kolam Renang TASA (Pamulang) dibuat dengan Laravel, Blade Template, dan Bootstrap 5.
Project ini adalah lanjutan project sebelum UTS, ditambah fitur **Backend / Halaman Administrator**.

## Fitur

**Halaman publik**
- Home, Tentang Kami, Fasilitas & Layanan (filter kategori + pagination), Detail Layanan, Info Pengunjung (jam, tiket, les renang, hidroterapi, lokasi, TASA Club, FAQ), Berita, Galeri, Kontak
- Semua isi (profil, layanan, berita, galeri) diambil dari database dan dikelola lewat halaman admin
- Form "Kirim Pesan" di halaman Kontak (validasi Laravel, pesan masuk tersimpan di database)

**Backend (halaman admin, `/admin`)**
1. **Authentication manual** - login & logout dengan Session Laravel, password disimpan dengan Hash, halaman admin dilindungi Middleware (`AdminAuth`). Tidak memakai Breeze/UI/Jetstream/Fortify.
2. **CRUD** - Profil Perusahaan, Produk/Layanan, Artikel/Berita, Galeri (+ Pesan Masuk: lihat & hapus)
3. **Report PDF** - laporan data Produk/Layanan lengkap dengan foto (bisa difilter per kategori) memakai DomPDF
4. **Dashboard Admin** - ringkasan jumlah data + menu pengelolaan
5. **Validasi form** - semua form memakai validasi Laravel (pesan error Bahasa Indonesia)
6. **Upload gambar** - Produk/Layanan, Artikel, Galeri, dan Logo Profil (disimpan di `public/uploads`)

## Akun admin
- URL login : `/login`
- Email     : `admin@tasa.com`
- Password  : `admin12345`

## Cara menjalankan
1. `composer install`
2. Salin `.env.example` menjadi `.env` (kalau belum ada), pastikan `DB_DATABASE=db_kolam_renang_tasa`
3. Buat database kosong `db_kolam_renang_tasa` di phpMyAdmin
4. `php artisan key:generate`
5. Pilih salah satu:
   - `php artisan migrate:fresh --seed` (membuat tabel + data contoh + akun admin), **atau**
   - import file `database/db_kolam_renang_tasa.sql` lewat phpMyAdmin
6. `php artisan serve`, lalu buka http://127.0.0.1:8000
