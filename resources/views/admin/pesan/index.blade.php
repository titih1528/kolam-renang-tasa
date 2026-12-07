@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Email / WhatsApp</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th style="width:100px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesans as $item)
                    <tr>
                        <td>{{ $pesans->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td>{{ $item->kontak }}</td>
                        <td style="white-space: pre-line">{{ $item->pesan }}</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.pesan.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $pesans->links('pagination::bootstrap-5') }}</div>
@endsection
