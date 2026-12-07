<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Kolam Renang TASA</title>

    @if (file_exists(public_path('Bootstrap/css/bootstrap.min.css')))
        <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    <style>
        body { background-color: #f4f6fb; }
        .sidebar { width: 250px; min-height: 100vh; background: #0b3d91; }
        .sidebar .nav-link { color: #dbe5ff; border-radius: .5rem; padding: .6rem .9rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: #0b3d91; font-weight: 600; }
        .thumb { width: 70px; height: 50px; object-fit: cover; border-radius: .4rem; }
        .stat-card { border: 0; border-left: 5px solid #0d6efd; }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex flex-column flex-md-row">

    {{-- SIDEBAR --}}
    <aside class="sidebar p-3 text-white flex-shrink-0">
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('img/logotasa.png') }}" alt="Logo" height="38" class="bg-white rounded p-1 me-2">
            <div>
                <div class="fw-bold lh-sm">Admin TASA</div>
                <small class="text-white-50">Panel Pengelola</small>
            </div>
        </div>

        <ul class="nav nav-pills flex-column gap-1 mb-4">
            <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" href="{{ route('admin.profil.index') }}">Profil Perusahaan</a></li>
            <li><a class="nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}" href="{{ route('admin.layanan.index') }}">Produk / Layanan</a></li>
            <li><a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}" href="{{ route('admin.artikel.index') }}">Artikel / Berita</a></li>
            <li><a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">Galeri</a></li>
            <li><a class="nav-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}" href="{{ route('admin.pesan.index') }}">Pesan Masuk</a></li>
        </ul>

        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light btn-sm w-100 mb-2">Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm w-100">Logout</button>
        </form>
    </aside>

    {{-- KONTEN --}}
    <div class="flex-grow-1">
        <div class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">@yield('title', 'Dashboard')</h5>
            <span class="text-muted small">Login sebagai <strong>{{ session('admin_nama') }}</strong></span>
        </div>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@if (file_exists(public_path('Bootstrap/js/bootstrap.bundle.min.js')))
    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
@else
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endif
@stack('scripts')
</body>
</html>
