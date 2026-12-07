<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Support\Upload;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    private function rules(): array
    {
        return [
            'judul'   => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'isi'     => ['required', 'string', 'min:20'],
            'gambar'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function index()
    {
        $artikels = Artikel::latest()->latest('id')->paginate(10);

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['gambar']);

        $data['slug'] = Artikel::buatSlug($data['judul']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Upload::simpan($request->file('gambar'), 'artikel');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', ['item' => $artikel]);
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules());
        unset($data['gambar']);

        if ($data['judul'] !== $artikel->judul) {
            $data['slug'] = Artikel::buatSlug($data['judul'], $artikel->id);
        }

        if ($request->hasFile('gambar')) {
            Upload::hapus($artikel->gambar);
            $data['gambar'] = Upload::simpan($request->file('gambar'), 'artikel');
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        Upload::hapus($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
