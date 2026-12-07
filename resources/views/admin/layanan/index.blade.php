@extends('layouts.admin')

@section('title', 'Produk / Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="{{ route('admin.layanan.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kategori...">
        @if (request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <button class="btn btn-outline-primary" type="submit">Cari</button>
    </form>

    <div class="d-flex flex-wrap gap-2">
        <form id="formPdfKategori" action="{{ route('admin.layanan.pdf') }}" method="GET" target="_blank" class="d-flex gap-2">
            <select id="selectKategori" name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <button class="btn btn-danger text-nowrap" type="submit">Cetak PDF</button>
        </form>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary text-nowrap">+ Tambah Data</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Jam Operasional</th>
                    <th style="width:150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanans as $item)
                    <tr>
                        <td>{{ $layanans->firstItem() + $loop->index }}</td>
                        <td><img src="{{ $item->foto ? asset($item->foto) : asset('img/depantasa.jpeg') }}" class="thumb" alt="{{ $item->nama }}"></td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->kategori }}</span></td>
                        <td>{{ $item->harga_format }}</td>
                        <td>{{ $item->jam_operasional }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.layanan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $layanans->links('pagination::bootstrap-5') }}</div>

<script>
    document.getElementById('selectKategori').addEventListener('change', function () {
        const url = new URL("{{ route('admin.layanan.index') }}");
        const qVal = document.querySelector('input[name="q"]').value;
        if (qVal) {
            url.searchParams.set('q', qVal);
        }
        if (this.value) {
            url.searchParams.set('kategori', this.value);
        }
        window.location.href = url.toString();
    });
</script>
@endsection