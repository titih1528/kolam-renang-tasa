<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk / Layanan</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; text-align: center; }

        .kop { text-align: center; border-bottom: 2px solid #0b3d91; padding-bottom: 8px; margin-bottom: 12px; }
        .kop img.logo { width: 130px; margin-bottom: 4px; }
        .kop h2 { margin: 0; font-size: 16px; color: #0b3d91; }
        .kop p { margin: 2px 0 0; font-size: 9.5px; color: #555; }

        h3 { text-align: center; margin: 0 0 6px; font-size: 13px; }
        .info { text-align: center; margin-bottom: 10px; font-size: 10px; line-height: 1.5; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td {
            border: 1px solid #888; padding: 5px 4px;
            text-align: center; vertical-align: middle;   /* semua isi kotak rata tengah */
        }
        table.data th { background: #0b3d91; color: #fff; }
        tr { page-break-inside: avoid; }
        img.foto { width: 70px; border: 1px solid #bbb; }
        .kosong { color: #999; font-size: 8px; }

        table.ttd { margin: 26px 0 0 auto; width: 40%; page-break-inside: avoid; }
        table.ttd td { border: none; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        @php $logo = \App\Support\Gambar::dataUri('img/logotasa.png', 320); @endphp
        @if ($logo)
            <img class="logo" src="{{ $logo }}" alt="Logo TASA"><br>
        @endif
        <h2>KOLAM RENANG TASA</h2>
        <p>Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416</p>
    </div>

    <h3>LAPORAN DATA PRODUK / LAYANAN</h3>
    <div class="info">
        Tanggal cetak : {{ now()->translatedFormat('d F Y, H:i') }} WIB<br>
        Kategori : {{ $kategori ?: 'Semua kategori' }} &nbsp;|&nbsp; Total data : {{ $layanans->count() }}
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:26px">No</th>
                <th style="width:80px">Foto</th>
                <th style="width:100px">Nama</th>
                <th style="width:75px">Kategori</th>
                <th>Deskripsi</th>
                <th style="width:72px">Harga</th>
                <th style="width:70px">Jam Operasional</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @php $foto = \App\Support\Gambar::dataUri($item->foto, 240, true); @endphp
                        @if ($foto)
                            <img src="{{ $foto }}" class="foto" alt="Foto">
                        @else
                            <span class="kosong">Tidak ada foto</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</td>
                    <td>{{ $item->harga_format }}</td>
                    <td>{{ $item->jam_operasional }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Pamulang, {{ now()->translatedFormat('d F Y') }}<br>
                Administrator<br><br><br><br>
                ( {{ session('admin_nama', 'Administrator') }} )
            </td>
        </tr>
    </table>
</body>
</html>
