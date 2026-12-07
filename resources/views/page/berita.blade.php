@extends('layouts.app')

@section('title', 'Berita')

@section('content')

<header class="hero-section text-center py-5">
    <div class="container py-3">
        <h1 class="display-5 fw-bold mb-2">Berita &amp; Artikel</h1>
        <p class="lead mb-0">Kabar dan kegiatan terbaru dari TASA</p>
    </div>
</header>

<div class="container py-5">
    <div class="row g-4">
        @forelse ($artikels as $item)
            <div class="col-md-6 col-lg-4">
                @include('partials.artikel-card', ['item' => $item])
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning py-4 shadow-sm">Belum ada berita yang ditampilkan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $artikels->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
