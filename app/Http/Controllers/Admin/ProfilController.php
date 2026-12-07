<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use App\Support\Upload;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'tagline'         => ['nullable', 'string', 'max:200'],
            'deskripsi'       => ['required', 'string'],
            'visi'            => ['nullable', 'string'],
            'misi'            => ['nullable', 'string'],
            'alamat'          => ['required', 'string', 'max:255'],
            'telepon'         => ['required', 'string', 'max:30'],
            'email'           => ['nullable', 'email', 'max:150'],
            'instagram'       => ['nullable', 'string', 'max:100'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'logo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function index()
    {
        $profils = ProfilPerusahaan::orderBy('id')->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = Upload::simpan($request->file('logo'), 'profil');
        }

        ProfilPerusahaan::create($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(ProfilPerusahaan $profil)
    {
        return view('admin.profil.edit', ['item' => $profil]);
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate($this->rules());
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            Upload::hapus($profil->logo);
            $data['logo'] = Upload::simpan($request->file('logo'), 'profil');
        }

        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diubah.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        Upload::hapus($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
