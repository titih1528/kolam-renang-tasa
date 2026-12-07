@extends('layouts.app')

@section('title', $wahana->nama)

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('wahana.index') }}">Fasilitas &amp; Layanan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $wahana->nama }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="{{ $wahana->foto ? asset($wahana->foto) : asset('img/depantasa.jpeg') }}"
                     class="w-100 h-100" style="object-fit: cover; min-height: 300px;" alt="{{ $wahana->nama }}">
            </div>
            <div class="col-md-6">
                <div class="p-4 p-lg-5">
                    <span class="badge bg-info text-dark mb-2">{{ $wahana->kategori }}</span>
                    <h1 class="fw-bold text-dark">{{ $wahana->nama }}</h1>
                    <p class="fs-3 fw-bold text-success my-3">{{ $wahana->harga_format }}</p>
                    <p class="text-secondary">{{ $wahana->deskripsi }}</p>

                    <table class="table table-borderless table-sm mb-4">
                        <tr><th style="width:40%">Kategori</th><td>{{ $wahana->kategori }}</td></tr>
                        <tr><th>Jam Operasional</th><td>{{ $wahana->jam_operasional }}</td></tr>
                        <tr><th>Harga</th><td>{{ $wahana->harga_format }}</td></tr>
                    </table>

                    <a href="{{ route('kontak') }}" class="btn btn-warning fw-bold px-4">Hubungi Kami</a>
                    <a href="{{ route('wahana.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    @if ($terkait->count())
        <h3 class="fw-bold text-primary mt-5 mb-3">Layanan Terkait</h3>
        <div class="row g-4">
            @foreach ($terkait as $item)
                <div class="col-md-6 col-lg-4">
                    @include('partials.wahana-card', ['item' => $item])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
