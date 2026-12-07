{{-- Kartu fasilitas. Dipanggil dengan: @include('partials.wahana-card', ['item' => $x]) --}}
<div class="card card-wahana h-100 shadow-sm border-0 rounded-3 overflow-hidden">
    <a href="{{ route('wahana.show', $item->id) }}">
        <img src="{{ $item->foto ? asset($item->foto) : asset('img/depantasa.jpeg') }}" class="card-img-top" alt="{{ $item->nama }}">
    </a>
    <div class="card-body d-flex flex-column">
        <span class="badge bg-info text-dark mb-2 align-self-start">{{ $item->kategori }}</span>
        <h5 class="card-title fw-bold text-dark">{{ $item->nama }}</h5>
        <p class="card-text text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
        <div class="pt-3 border-top d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small">Harga:</span>
            <span class="fw-bold text-success fs-5">{{ $item->harga_format }}</span>
        </div>
        <a href="{{ route('wahana.show', $item->id) }}" class="btn btn-primary w-100">Lihat Detail</a>
    </div>
</div>
