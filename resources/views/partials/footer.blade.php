<footer class="footer-pro mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="{{ asset('img/logotasa.png') }}" alt="Logo TASA" height="42" class="bg-white rounded p-1 mb-3">
                <p class="mb-2">{{ $profil->tagline ?? 'Senang, sehat, dan bahagia di TASA' }}</p>
                <p class="small mb-0">Kawasan hijau ramah lingkungan di Pamulang untuk berenang, makan bersama, belajar, dan berkegiatan bersama keluarga.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Menu</h6>
                <ul class="small">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('wahana.index') }}">Fasilitas &amp; Layanan</a></li>
                    <li><a href="{{ route('info') }}">Info Pengunjung</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li><a href="{{ route('galeri') }}">Galeri</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Layanan</h6>
                <ul class="small">
                    <li><a href="{{ route('wahana.index', ['kategori' => 'TASA Club / Renang']) }}">Tiket &amp; Berenang</a></li>
                    <li><a href="{{ route('wahana.index', ['kategori' => 'Les Renang']) }}">Les Renang Anak</a></li>
                    <li><a href="{{ route('wahana.index', ['kategori' => 'Hidroterapi']) }}">Hidroterapi</a></li>
                    <li><a href="{{ route('wahana.index', ['kategori' => 'Restoran & Cafe']) }}">Restoran &amp; Cafe</a></li>
                    <li><a href="{{ route('wahana.index', ['kategori' => 'Sekolah Cita Pelangi']) }}">Sekolah Cita Pelangi</a></li>
                    <li><a href="{{ route('wahana.index', ['kategori' => 'Nikahan di TASA']) }}">Nikahan di TASA</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Kontak</h6>
                <ul class="small">
                    <li>{{ $profil->alamat ?? 'Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416' }}</li>
                    <li>WhatsApp: <a href="{{ $profil?->wa_link ?? 'https://wa.me/6281944371997' }}" target="_blank" rel="noopener">{{ $profil->telepon ?? '+62 819-4437-1997' }}</a></li>
                    <li>Instagram: {{ $profil->instagram ?? '@kolamtasa' }}</li>
                    <li>Buka: {{ $profil->jam_operasional ?? 'Senin-Minggu (07.00-17.30 WIB)' }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="copy py-3 text-center small">
        <div class="container">&copy; {{ date('Y') }} {{ $profil->nama_perusahaan ?? 'Kolam Renang TASA' }}. All Rights Reserved. &middot; Company Profile Website - Project Laravel</div>
    </div>
</footer>
