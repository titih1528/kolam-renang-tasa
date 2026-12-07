{{-- Kartu harga program (Les Renang / Hidroterapi). Dipanggil: @include('partials.program-card', ['item' => $x]) --}}
@php
    $warna = $item->kategori === 'Hidroterapi' ? '#7c3aed' : '#0d6efd';
@endphp
<div class="price-card" style="--c: {{ $warna }}">
    <span class="tag">{{ $item->kategori }}</span>
    <h5>{{ $item->nama }}</h5>
    <p class="desc">{{ \Illuminate\Support\Str::limit($item->deskripsi, 130) }}</p>
    <div class="price">{{ $item->harga_format }}</div>
    <div class="time mb-3">Jam: {{ $item->jam_operasional }}</div>
    <a href="{{ route('wahana.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Lihat detail</a>
</div>
