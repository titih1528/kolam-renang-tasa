@extends('layouts.app')

@section('title', 'Info Pengunjung')

@section('content')

<header class="hero-section text-center py-5">
    <div class="container py-3">
        <h1 class="display-5 fw-bold mb-2">Info Pengunjung</h1>
        <p class="lead mb-0">Semua yang perlu kamu tahu sebelum datang ke TASA</p>
    </div>
</header>

{{-- Jam buka & tiket --}}
<section class="container py-5">
    <div class="section-head">
        <span class="eyebrow">Jam &amp; tiket</span>
        <h2>Jam buka dan harga tiket</h2>
        <p>Kolam renang buka setiap hari untuk seluruh keluarga.</p>
        <div class="bar"></div>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="price-card text-center" style="--c:#00aeef">
                <span class="tag mx-auto">Jam operasional</span>
                <div class="price mt-2">07.00 - 17.30</div>
                <div class="time">Senin - Minggu, setiap hari</div>
            </div>
        </div>
        @forelse ($tiket as $t)
            <div class="col-md-4">
                <div class="price-card text-center" style="--c:#0d6efd">
                    <span class="tag mx-auto">{{ $t->nama }}</span>
                    <div class="price mt-2">{{ $t->harga_format }}</div>
                    <div class="time">{{ \Illuminate\Support\Str::limit($t->deskripsi, 70) }}</div>
                </div>
            </div>
        @empty
            <div class="col-md-8"><div class="alert alert-warning mb-0">Data tiket belum tersedia.</div></div>
        @endforelse
    </div>
    <p class="text-center text-muted small mt-3 mb-0">Harga dapat berubah sewaktu-waktu. Konfirmasi lewat WhatsApp untuk informasi terbaru.</p>
</section>

{{-- Kolam --}}
<section class="band-soft py-5">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Kolam</span>
            <h2>Dua tipe kolam renang</h2>
            <div class="bar"></div>
        </div>
        @include('partials.pool-cards')

        <div class="row g-3 mt-4">
            @php
                $aman = [
                    ['Tim life-guard', 'Tersertifikasi pelatihan khusus dan dilengkapi peralatan penyelamat.'],
                    ['Air dipantau rutin', 'Kualitas air dicek beberapa kali sehari. Kolam ditutup sementara jika kadar di luar batas aman.'],
                    ['Sewa ban anak', 'Tersedia ban berenang untuk anak usia dini yang belum bisa berenang.'],
                    ['P3K gratis', 'Obat pertolongan pertama tersedia untuk semua pengunjung yang membutuhkan.'],
                ];
            @endphp
            @foreach ($aman as [$j, $d])
                <div class="col-sm-6 col-lg-3">
                    <div class="bg-white rounded-4 p-3 h-100 shadow-sm feature-box">
                        <div class="fw-bold" style="color:var(--tasa-deep)">{{ $j }}</div>
                        <div class="small text-muted">{{ $d }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Les renang & hidroterapi (dari database) --}}
@if ($les->count())
<section class="container py-5">
    <div class="section-head">
        <span class="eyebrow">Les renang</span>
        <h2>Les renang anak bersama coach bersertifikasi</h2>
        <p>Belajar berenang dari dasar di kolam TASA. Satu paket 4 pertemuan, dua kali seminggu, 60 menit per sesi. Sudah termasuk tiket masuk murid dan 1 pendamping.</p>
        <div class="bar"></div>
    </div>
    <div class="row g-4 justify-content-center">
        @foreach ($les as $item)
            <div class="col-md-6 col-lg-4">@include('partials.program-card', ['item' => $item])</div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">
        <strong>Jadwal kelas:</strong> Senin - Jumat pukul 08.00, 09.00, 15.00, dan 16.00. Sabtu - Minggu mulai pukul 07.00 (tambahan sesi pagi). Untuk kelas privat (satu anak, satu coach), tanyakan harganya lewat WhatsApp.
    </div>
</section>
@endif

@if ($hidro->count())
<section class="band-soft py-5">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Hidroterapi</span>
            <h2>Gerak ringan, hati senang di dalam air</h2>
            <p>Air menopang tubuh sehingga gerakan terasa lebih ringan. Latihan peregangan dan kekuatan didampingi pendamping setiap pagi.</p>
            <div class="bar"></div>
        </div>
        <div class="row g-4">
            @foreach ($hidro as $item)
                <div class="col-md-6 col-lg-3">@include('partials.program-card', ['item' => $item])</div>
            @endforeach
        </div>
        <p class="text-center text-muted small mt-3 mb-0">Biaya kelas sudah termasuk tiket masuk peserta. Paket 4 pertemuan juga sudah termasuk tiket pendamping.</p>
    </div>
</section>
@endif

@include('partials.lokasi-akses')

@include('partials.tasa-club')

@include('partials.faq')

<section class="cta-band py-5 text-center">
    <div class="container">
        <h3 class="fw-bold mb-3">Masih ada yang ingin ditanyakan?</h3>
        <p class="mb-4 fs-5">Tim TASA siap membantu lewat WhatsApp.</p>
        <a href="{{ $profil?->wa_link ?? 'https://wa.me/6281944371997' }}" target="_blank" rel="noopener" class="btn btn-warning fw-bold btn-lg shadow">Chat WhatsApp</a>
        <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg ms-1">Halaman Kontak</a>
    </div>
</section>

@endsection
