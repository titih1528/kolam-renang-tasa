@extends('layouts.app')

@section('title', 'Home')

@section('content')

<header class="hero-pro">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow-pill mb-3">Kolam Renang TASA &middot; Pamulang</span>
                <h1 class="display-5 mb-3">Selamat datang di kawasan hijau ramah lingkungan bagi <span class="accent">keluarga Pamulang</span></h1>
                <p class="lead fs-4 mb-4">Senang, sehat, dan bahagia di TASA</p>
                <p class="mb-4 opacity-75" style="max-width:560px">Berenang bersama keluarga, les renang anak, hidroterapi, makan di restoran, sampai merayakan hari bahagia, semuanya ada dalam satu kawasan asri.</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('wahana.index') }}" class="btn btn-warning btn-lg fw-bold shadow px-4 py-2">Lihat Fasilitas &amp; Layanan</a>
                    <a href="{{ $profil?->wa_link ?? 'https://wa.me/6281944371997' }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-lg px-4 py-2">Hubungi via WhatsApp</a>
                </div>
                <span class="chip">Kolam anak-anak &middot; 60 cm</span>
                <span class="chip">Kolam remaja &amp; dewasa &middot; hingga 2 meter</span>
                <span class="chip">Dijaga tim life-guard</span>
            </div>
            <div class="col-lg-5">
                <div class="hero-photo">
                    <img src="{{ asset('img/kolam-dewasa.jpg') }}" alt="Kolam renang TASA">
                    <span class="float-badge b1">Buka setiap hari 07.00 - 17.30</span>
                    <span class="float-badge b2">Sejak 1997</span>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Strip angka ringkas --}}
<section class="container stat-strip">
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="stat"><div class="num">1997</div><div class="lbl">Berdiri dan melayani warga Pamulang</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat"><div class="num">2 Kolam</div><div class="lbl">Anak-anak dan remaja &amp; dewasa</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat"><div class="num">07.00 - 17.30</div><div class="lbl">Buka setiap hari</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat"><div class="num">50 + 110</div><div class="lbl">Parkir mobil &amp; motor, ada CCTV</div></div></div>
    </div>
</section>

{{-- Dua tipe kolam --}}
<section class="container py-5 mt-4">
    <div class="section-head">
        <span class="eyebrow">Berenang</span>
        <h2>Dua tipe kolam renang</h2>
        <p>Pilih kolam yang pas untuk setiap anggota keluarga.</p>
        <div class="bar"></div>
    </div>
    @include('partials.pool-cards')
</section>

{{-- Jelajahi layanan --}}
<section class="band-soft py-5">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Layanan</span>
            <h2>Lebih dari sekadar kolam renang</h2>
            <p>Jelajahi semua yang bisa kamu nikmati di TASA.</p>
            <div class="bar"></div>
        </div>
        <div class="row g-4">
            @php
                $tiles = [
                    ['TASA Club / Renang', 'Berenang & Tiket', 'Tiket harian weekday dan weekend untuk seluruh keluarga.', '🏊', '#0d6efd'],
                    ['Les Renang', 'Les Renang Anak', 'Belajar berenang bersama coach bersertifikasi, usia 1-10 tahun.', '🧒', '#00aeef'],
                    ['Hidroterapi', 'Hidroterapi', 'Latihan gerak ringan di air bersama pendamping setiap pagi.', '🌿', '#7c3aed'],
                    ['Restoran & Cafe', 'Restoran & Cafe', 'Menu nusantara dan western, plus santai di taman rindang.', '🍽️', '#e8590c'],
                    ['Sekolah Cita Pelangi', 'Sekolah Cita Pelangi', 'KB dan TK yang menumbuhkan karakter kreatif dan eksploratif.', '🎨', '#d6336c'],
                    ['Nikahan di TASA', 'Nikahan di TASA', 'Pernikahan garden party, lamaran, dan acara keluarga.', '💍', '#c2255c'],
                    ['Kegiatan Event', 'Kegiatan & Event', 'Kelas komunitas akhir pekan, bazar, dan kolaborasi warga.', '🎉', '#f59f00'],
                    ['Fasilitas Umum', 'Taman & Area Bermain', 'Ruang terbuka hijau yang ramah anak dan keluarga.', '🌳', '#198754'],
                ];
            @endphp
            @foreach ($tiles as [$kat, $judul, $desk, $ikon, $warna])
                <div class="col-sm-6 col-lg-3">
                    <a class="tile" style="--c: {{ $warna }}" href="{{ route('wahana.index', ['kategori' => $kat]) }}">
                        <div class="ico">{{ $ikon }}</div>
                        <h5>{{ $judul }}</h5>
                        <p>{{ $desk }}</p>
                        <span class="go">Lihat selengkapnya &rarr;</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Program unggulan (diambil dari database: kategori Les Renang & Hidroterapi) --}}
@if (isset($program) && $program->count())
<section class="container py-5">
    <div class="section-head">
        <span class="eyebrow">Program unggulan</span>
        <h2>Belajar berenang &amp; bergerak lebih ringan</h2>
        <p>Les renang anak dan kelas hidroterapi, dipandu pendamping berpengalaman.</p>
        <div class="bar"></div>
    </div>
    <div class="row g-4">
        @foreach ($program as $item)
            <div class="col-md-6 col-lg-4">
                @include('partials.program-card', ['item' => $item])
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('info') }}" class="btn btn-outline-primary">Info jadwal &amp; ketentuan</a>
    </div>
</section>
@endif


<section class="container py-5">
    <div class="section-head">
        <span class="eyebrow">Keselamatan</span>
        <h2>Keselamatan kamu yang utama</h2>
        <p>Nyaman dan aman jadi kepentingan utama selama kamu dan keluarga bermain di TASA</p>
        <div class="bar"></div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-3 shadow-sm border-0 h-100 feature-box d-flex align-items-start">
                <div class="icon-check me-3 fs-5">✓</div>
                <div>
                    <h5 class="fw-bold text-dark mb-2">Tersedia Tim Life-Guard</h5>
                    <p class="text-secondary mb-0">Tim life guard TASA telah tersertifikasi pelatihan khusus dan dilengkapi oleh peralatan penyelamat.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-3 shadow-sm border-0 h-100 feature-box d-flex align-items-start">
                <div class="icon-check me-3 fs-5">✓</div>
                <div>
                    <h5 class="fw-bold text-dark mb-2">2x sehari monitor Air</h5>
                    <p class="text-secondary mb-0">Tim air TASA selalu melakukan kontrol kondisi air 2x dalam satu hari untuk memastikan kualitas air yang baik.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-3 shadow-sm border-0 h-100 feature-box d-flex align-items-start">
                <div class="icon-check me-3 fs-5">✓</div>
                <div>
                    <h5 class="fw-bold text-dark mb-2">Tersedia Sewa Ban Berenang Anak-anak</h5>
                    <p class="text-secondary mb-0">Untuk anak usia dini yang belum bisa berenang, TASA menyediakan Ban yang mendukung kenyamanan selama berenang di TASA.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-3 shadow-sm border-0 h-100 feature-box d-flex align-items-start">
                <div class="icon-check me-3 fs-5">✓</div>
                <div>
                    <h5 class="fw-bold text-dark mb-2">Standard P3K</h5>
                    <p class="text-secondary mb-0">TASA menyediakan persediaan obat pertolongan pertama untuk semua pengunjung yang membutuhkan (Gratis).</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.lokasi-akses')

<section class="container py-5">
    <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <span class="eyebrow text-uppercase fw-bold small" style="color:var(--tasa-cyan);letter-spacing:.12em">TASA Club</span>
            <h3 class="fw-bold mb-1" style="color:var(--tasa-deep)">Berenang 5 kali, dapat 1 tiket gratis</h3>
            <p class="text-muted mb-0">Daftar gratis cukup dengan nomor HP. Setiap tiket berenang memberi 10 poin.</p>
        </div>
        <a href="{{ route('info') }}#club" class="btn btn-primary btn-lg px-4 flex-shrink-0">Pelajari programnya</a>
    </div>
</section>

@if (isset($artikels) && $artikels->count())
<section class="container pb-5">
    <div class="section-head">
        <span class="eyebrow">Kabar TASA</span>
        <h2>Berita Terbaru</h2>
        <p>Kabar dan kegiatan terbaru dari TASA</p>
        <div class="bar"></div>
    </div>
    <div class="row g-4">
        @foreach ($artikels as $item)
            <div class="col-md-6 col-lg-4">
                @include('partials.artikel-card', ['item' => $item])
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('berita.index') }}" class="btn btn-outline-primary">Lihat Semua Berita</a>
    </div>
</section>
@endif

<section class="cta-band py-5 text-center">
    <div class="container">
        <h3 class="fw-bold mb-3">Buat cerita dan kenangan di TASA</h3>
        <p class="mb-4 fs-5">Dari rekreasi keluarga, nikahan sampai sekolah di TASA</p>
        <a href="{{ route('kontak') }}" class="btn btn-light text-primary fw-bold btn-lg shadow">Hubungi Kami</a>
        <a href="{{ route('info') }}" class="btn btn-outline-light btn-lg ms-1">Info Pengunjung</a>
    </div>
</section>

@endsection
