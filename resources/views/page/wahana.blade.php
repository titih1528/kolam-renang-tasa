@extends('layouts.app')

@section('title', 'Fasilitas & Layanan')

@section('content')

<header class="hero-section text-center py-5">
    <div class="container py-3">
        <h1 class="display-5 fw-bold mb-2">Fasilitas &amp; Layanan</h1>
        <p class="lead mb-0">Senang, sehat, dan bahagia di TASA</p>
    </div>
</header>

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">Fasilitas &amp; Layanan Unggulan</h2>
        <p class="text-muted">Jelajahi berbagai pilihan kolam dan fasilitas menarik yang kami sediakan untuk Anda.</p>
    </div>

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('wahana.index') }}"
           class="btn btn-sm {{ request('kategori') ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
        @foreach ($kategoris as $kat)
            <a href="{{ route('wahana.index', ['kategori' => $kat]) }}"
               class="btn btn-sm {{ request('kategori') == $kat ? 'btn-primary' : 'btn-outline-primary' }}">{{ $kat }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($wahanas as $item)
            <div class="col-md-6 col-lg-4">
                @include('partials.wahana-card', ['item' => $item])
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning py-4 shadow-sm">Belum ada data fasilitas &amp; layanan yang ditampilkan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $wahanas->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
