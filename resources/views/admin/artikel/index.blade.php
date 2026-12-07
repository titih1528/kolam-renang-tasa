@extends('layouts.admin')

@section('title', 'Artikel / Berita')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th style="width:150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikels as $item)
                    <tr>
                        <td>{{ $artikels->firstItem() + $loop->index }}</td>
                        <td><img src="{{ $item->gambar ? asset($item->gambar) : asset('img/depantasa.jpeg') }}" class="thumb" alt="{{ $item->judul }}"></td>
                        <td>
                            <div class="fw-semibold">{{ $item->judul }}</div>
                            <small class="text-muted">{{ $item->ringkasan }}</small>
                        </td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.artikel.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.artikel.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $artikels->links('pagination::bootstrap-5') }}</div>
@endsection
