<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Support\Upload;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    // $wajibGambar = true saat tambah data, false saat ubah data (gambar lama boleh dipertahankan)
    private function rules(bool $wajibGambar): array
    {
        return [
            'judul'     => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'gambar'    => [$wajibGambar ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $data['gambar'] = Upload::simpan($request->file('gambar'), 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', ['item' => $galeri]);
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->rules(false));
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            Upload::hapus($galeri->gambar);
            $data['gambar'] = Upload::simpan($request->file('gambar'), 'galeri');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        Upload::hapus($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
