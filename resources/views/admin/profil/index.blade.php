@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Data yang tampil di website adalah profil dengan nomor urut paling atas.</p>
    <a href="{{ route('admin.profil.create') }}" class="btn btn-primary">+ Tambah Profil</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Logo</th>
                    <th>Nama Perusahaan</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Jam Operasional</th>
                    <th style="width:150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profils as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ $item->logo ? asset($item->logo) : asset('img/logotasa.png') }}" class="thumb" alt="Logo"></td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_perusahaan }}</div>
                            <small class="text-muted">{{ $item->tagline }}</small>
                            @if ($loop->first) <span class="badge bg-success ms-1">Tampil di website</span> @endif
                        </td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>{{ $item->jam_operasional }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.profil.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.profil.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data profil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
