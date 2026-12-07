@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4">
            <img src="{{ asset('img/kolam-dewasa.jpg') }}" class="img-fluid rounded-3 shadow" alt="Kolam Renang Tasa">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold text-primary mb-3">{{ $profil->nama_perusahaan ?? 'Kolam Renang TASA' }}</h2>
            <p class="lead text-secondary">"{{ $profil->tagline ?? 'Senang, sehat, dan bahagia di TASA' }}"</p>
            <p>{{ $profil->deskripsi ?? '(TASA Swimming Pool) di Pamulang, Tangerang Selatan, pertama kali didirikan pada tanggal 3 September 1997.' }}</p>
            <p class="text-muted">#SehatBarengTASA</p>
        </div>
    </div>

    @if (!empty($profil?->visi) || !empty($profil?->misi))
        <div class="row g-4 mt-4">
            @if (!empty($profil->visi))
                <div class="col-md-6">
                    <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                        <h4 class="fw-bold text-primary">Visi</h4>
                        <p class="mb-0">{{ $profil->visi }}</p>
                    </div>
                </div>
            @endif
            @if (!empty($profil->misi))
                <div class="col-md-6">
                    <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                        <h4 class="fw-bold text-primary">Misi</h4>
                        <ul class="mb-0 ps-3">
                            @foreach (preg_split('/\r\n|\r|\n/', trim($profil->misi)) as $baris)
                                @if (trim($baris) !== '')
                                    <li>{{ $baris }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>

{{-- Perjalanan TASA --}}
<section class="band-soft py-5 mt-4">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Perjalanan kami</span>
            <h2>Dari kolam renang keluarga menjadi ruang bersama</h2>
            <div class="bar"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline">
                    <div class="item">
                        <div class="year">3 September 1997</div>
                        <h5 class="fw-bold mb-1">TASA Swimming Pool berdiri</h5>
                        <p class="text-secondary mb-0">Didirikan di Pamulang, Tangerang Selatan, oleh mendiang Ria Natanagara br. Tobing, perenang nasional Indonesia yang berprestasi.</p>
                    </div>
                    <div class="item">
                        <div class="year">Tumbuh bersama warga</div>
                        <h5 class="fw-bold mb-1">Satu kawasan, banyak kegiatan</h5>
                        <p class="text-secondary mb-0">Selain kolam renang, hadir restoran dan cafe taman, sekolah anak usia dini Cita Pelangi, ruang pernikahan garden party, serta kegiatan komunitas akhir pekan.</p>
                    </div>
                    <div class="item">
                        <div class="year">Hingga kini</div>
                        <h5 class="fw-bold mb-1">Ruang terbuka hijau untuk keluarga</h5>
                        <p class="text-secondary mb-0">TASA terus menjadi destinasi rekreasi keluarga dengan kolam renang, les renang anak, hidroterapi, dan program TASA Club.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Nilai --}}
<section class="container py-5">
    <div class="section-head">
        <span class="eyebrow">Kenapa TASA</span>
        <h2>Yang kami jaga setiap hari</h2>
        <div class="bar"></div>
    </div>
    @php
        $nilai = [
            ['🛟', 'Aman dan nyaman', 'Tim life-guard, standar P3K, dan pemantauan kualitas air secara rutin.'],
            ['🌳', 'Asri dan hijau', 'Kawasan teduh dengan pepohonan rindang yang ramah lingkungan.'],
            ['👨‍👩‍👧', 'Untuk semua usia', 'Dari balita belajar berenang sampai dewasa yang ingin bergerak lebih ringan.'],
            ['🤝', 'Terbuka untuk komunitas', 'Tempat warga Pamulang berkegiatan, berkolaborasi, dan berkumpul.'],
        ];
    @endphp
    <div class="row g-4">
        @foreach ($nilai as [$ikon, $judul, $desk])
            <div class="col-sm-6 col-lg-3">
                <div class="tile" style="--c: #0d6efd">
                    <div class="ico">{{ $ikon }}</div>
                    <h5>{{ $judul }}</h5>
                    <p class="mb-0">{{ $desk }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

@include('partials.lokasi-akses')
@endsection
