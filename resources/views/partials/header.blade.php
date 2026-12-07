<nav class="navbar navbar-expand-xl navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            <img src="{{ asset('img/logotasa.png') }}" alt="Logo Tasa" height="35" class="me-2 d-inline-block align-text-top rounded bg-white p-1">
            Kolam Renang TASA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fs-6">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-bold' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('wahana.*') ? 'active fw-bold' : '' }}" href="{{ route('wahana.index') }}">Fasilitas &amp; Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('info') ? 'active fw-bold' : '' }}" href="{{ route('info') }}">Info Pengunjung</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('berita.*') ? 'active fw-bold' : '' }}" href="{{ route('berita.index') }}">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active fw-bold' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-bold' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                </li>
                <li class="nav-item ms-xl-2">
                    <a class="btn btn-sm btn-outline-light mt-1" href="{{ session()->has('admin_id') ? route('admin.dashboard') : route('login') }}">{{ session()->has('admin_id') ? 'Dashboard Admin' : 'Login Admin' }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
