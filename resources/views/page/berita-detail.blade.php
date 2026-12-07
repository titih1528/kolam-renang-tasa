@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $artikel->judul }}</li>
        </ol>
    </nav>

    <article class="bg-white rounded-3 shadow-sm overflow-hidden">
        @if ($artikel->gambar)
            <img src="{{ asset($artikel->gambar) }}" class="w-100" style="max-height: 420px; object-fit: cover;" alt="{{ $artikel->judul }}">
        @endif
        <div class="p-4 p-lg-5">
            <h1 class="fw-bold text-dark">{{ $artikel->judul }}</h1>
            <p class="text-muted">{{ $artikel->created_at->translatedFormat('d F Y') }} &middot; Oleh {{ $artikel->penulis }}</p>
            <hr>
            <div style="white-space: pre-line;">{{ $artikel->isi }}</div>
        </div>
    </article>

    @if ($lainnya->count())
        <h3 class="fw-bold text-primary mt-5 mb-3">Berita Lainnya</h3>
        <div class="row g-4">
            @foreach ($lainnya as $item)
                <div class="col-md-6 col-lg-4">
                    @include('partials.artikel-card', ['item' => $item])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
