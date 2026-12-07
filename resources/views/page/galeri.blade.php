@extends('layouts.app')

@section('title', 'Galeri')

@section('content')

<header class="hero-section text-center py-5">
    <div class="container py-3">
        <h1 class="display-5 fw-bold mb-2">Galeri</h1>
        <p class="lead mb-0">Momen dan suasana di TASA</p>
    </div>
</header>

<div class="container py-5">
    <div class="row g-4">
        @forelse ($galeris as $item)
            <div class="col-sm-6 col-lg-4">
                <div class="card card-wahana h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                    <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-1">{{ $item->judul }}</h5>
                        @if ($item->deskripsi)
                            <p class="card-text text-secondary mb-0">{{ $item->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning py-4 shadow-sm">Belum ada foto galeri.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $galeris->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
