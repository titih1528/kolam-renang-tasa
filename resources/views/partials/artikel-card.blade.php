{{-- Kartu artikel. Dipanggil dengan: @include('partials.artikel-card', ['item' => $x]) --}}
<div class="card card-wahana h-100 shadow-sm border-0 rounded-3 overflow-hidden">
    <a href="{{ route('berita.show', $item->slug) }}">
        <img src="{{ $item->gambar ? asset($item->gambar) : asset('img/depantasa.jpeg') }}" class="card-img-top" alt="{{ $item->judul }}">
    </a>
    <div class="card-body d-flex flex-column">
        <small class="text-muted mb-1">{{ $item->created_at->translatedFormat('d F Y') }} &middot; {{ $item->penulis }}</small>
        <h5 class="card-title fw-bold text-dark">{{ $item->judul }}</h5>
        <p class="card-text text-secondary flex-grow-1">{{ $item->ringkasan }}</p>
        <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary w-100">Baca Selengkapnya</a>
    </div>
</div>
