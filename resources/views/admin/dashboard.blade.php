@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Halo, {{ session('admin_nama') }} 👋</h4>
    <p class="text-muted mb-0">Ringkasan data website Kolam Renang TASA.</p>
</div>

{{-- Ringkasan jumlah data --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg">
        <div class="card stat-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Produk / Layanan</div>
            <div class="fs-2 fw-bold text-primary">{{ $total['layanan'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card shadow-sm h-100" style="border-left-color:#198754"><div class="card-body">
            <div class="text-muted small">Artikel / Berita</div>
            <div class="fs-2 fw-bold text-success">{{ $total['artikel'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card shadow-sm h-100" style="border-left-color:#fd7e14"><div class="card-body">
            <div class="text-muted small">Foto Galeri</div>
            <div class="fs-2 fw-bold" style="color:#fd7e14">{{ $total['galeri'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card shadow-sm h-100" style="border-left-color:#6f42c1"><div class="card-body">
            <div class="text-muted small">Profil Perusahaan</div>
            <div class="fs-2 fw-bold" style="color:#6f42c1">{{ $total['profil'] }}</div>
        </div></div>
    </div>
    <div class="col-12 col-lg">
        <div class="card stat-card shadow-sm h-100" style="border-left-color:#dc3545"><div class="card-body">
            <div class="text-muted small">Pesan Masuk</div>
            <div class="fs-2 fw-bold text-danger">{{ $total['pesan'] }}</div>
        </div></div>
    </div>
</div>

{{-- Menu pengelolaan sistem --}}
<h5 class="fw-bold mb-3">Menu Pengelolaan</h5>
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Profil Perusahaan</h6>
            <p class="text-muted small">Kelola identitas, sejarah, visi misi, dan kontak perusahaan.</p>
            <a href="{{ route('admin.profil.index') }}" class="btn btn-primary btn-sm">Kelola</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Produk / Layanan</h6>
            <p class="text-muted small">Kelola fasilitas &amp; layanan, harga, serta cetak laporan PDF.</p>
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-primary btn-sm">Kelola</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Artikel / Berita</h6>
            <p class="text-muted small">Tulis dan kelola artikel atau berita terbaru.</p>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-primary btn-sm">Kelola</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Galeri</h6>
            <p class="text-muted small">Unggah dan kelola foto galeri website.</p>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-primary btn-sm">Kelola</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Pesan Masuk</h6>
            <p class="text-muted small">Lihat pesan dari pengunjung lewat halaman Kontak.</p>
            <a href="{{ route('admin.pesan.index') }}" class="btn btn-primary btn-sm">Lihat</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6 class="fw-bold">Laporan PDF</h6>
            <p class="text-muted small">Cetak laporan data produk / layanan dalam bentuk PDF.</p>
            <a href="{{ route('admin.layanan.pdf') }}" target="_blank" class="btn btn-danger btn-sm">Cetak PDF</a>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">Artikel Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($artikelTerbaru as $a)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $a->judul }}</span>
                        <small class="text-muted">{{ $a->created_at->translatedFormat('d M Y') }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">Pesan Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($pesanTerbaru as $p)
                    <li class="list-group-item">
                        <div class="fw-semibold">{{ $p->nama }} <small class="text-muted fw-normal">({{ $p->kontak }})</small></div>
                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($p->pesan, 80) }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
