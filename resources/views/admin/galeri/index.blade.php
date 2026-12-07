@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">+ Tambah Foto</a>
</div>

<div class="row g-3">
    @forelse ($galeris as $item)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <img src="{{ asset($item->gambar) }}" class="card-img-top" style="height:170px;object-fit:cover" alt="{{ $item->judul }}">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                    <p class="text-muted small mb-0">{{ $item->deskripsi }}</p>
                </div>
                <div class="card-footer bg-white border-0 pt-0 d-flex gap-2">
                    <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-warning">Belum ada foto galeri.</div></div>
    @endforelse
</div>

<div class="mt-3 d-flex justify-content-center">{{ $galeris->links('pagination::bootstrap-5') }}</div>
@endsection
