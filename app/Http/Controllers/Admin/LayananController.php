<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KolamRenangTasa;
use App\Support\Upload;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * CRUD Produk / Layanan (tabel kolam_renang_tasa) + Report PDF.
 */
class LayananController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'            => ['required', 'string', 'max:150'],
            'kategori'        => ['required', 'string', 'max:100'],
            'deskripsi'       => ['required', 'string'],
            'harga'           => ['required', 'integer', 'min:0', 'max:2000000000'],
            'jam_operasional' => ['required', 'string', 'max:50'],
            'foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function index(Request $request)
    {
        $query = KolamRenangTasa::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $layanans  = $query->orderBy('id')->paginate(10)->withQueryString();
        $kategoris = KolamRenangTasa::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.layanan.index', compact('layanans', 'kategoris'));
    }

    public function create()
    {
        return view('admin.layanan.create', [
            'kategoris' => KolamRenangTasa::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = Upload::simpan($request->file('foto'), 'layanan');
        }

        KolamRenangTasa::create($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit(KolamRenangTasa $layanan)
    {
        return view('admin.layanan.edit', [
            'item'      => $layanan,
            'kategoris' => KolamRenangTasa::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    public function update(Request $request, KolamRenangTasa $layanan)
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            Upload::hapus($layanan->foto);
            $data['foto'] = Upload::simpan($request->file('foto'), 'layanan');
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil diubah.');
    }

    public function destroy(KolamRenangTasa $layanan)
    {
        Upload::hapus($layanan->foto);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil dihapus.');
    }

    // Report PDF data layanan (bisa difilter per kategori)
    public function cetakPdf(Request $request)
    {
        $query = KolamRenangTasa::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $layanans = $query->orderBy('kategori')->orderBy('id')->get();
        $kategori = $request->kategori;

        $pdf = Pdf::loadView('admin.layanan.pdf', compact('layanans', 'kategori'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-layanan-tasa.pdf');
    }
}