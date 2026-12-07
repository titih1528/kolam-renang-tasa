<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KolamRenangTasa;
use App\Models\Pesan;
use Illuminate\Http\Request;

class KolamRenangTasaController extends Controller
{
    public function home()
    {
        $artikels = Artikel::latest()->latest('id')->take(3)->get();

        // Program unggulan (kategori Les Renang & Hidroterapi) dikelola dari admin
        $program = KolamRenangTasa::whereIn('kategori', ['Les Renang', 'Hidroterapi'])
            ->orderBy('id')
            ->get();

        return view('page.home', compact('artikels', 'program'));
    }

    public function tentang()
    {
        return view('page.tentang');
    }

    // Daftar fasilitas & layanan (bisa difilter per kategori)
    public function index(Request $request)
    {
        $query = KolamRenangTasa::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $wahanas   = $query->orderBy('id')->paginate(6)->withQueryString();
        $kategoris = KolamRenangTasa::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('page.wahana', compact('wahanas', 'kategoris'));
    }

    // Detail satu fasilitas / layanan
    public function show($id)
    {
        $wahana = KolamRenangTasa::findOrFail($id);

        $terkait = KolamRenangTasa::where('kategori', $wahana->kategori)
            ->where('id', '!=', $wahana->id)
            ->take(3)
            ->get();

        return view('page.wahana-detail', compact('wahana', 'terkait'));
    }

    // Daftar artikel / berita
    public function berita()
    {
        $artikels = Artikel::latest()->latest('id')->paginate(6);

        return view('page.berita', compact('artikels'));
    }

    public function beritaShow($slug)
    {
        $artikel = Artikel::where('slug', $slug)->firstOrFail();

        $lainnya = Artikel::where('id', '!=', $artikel->id)->latest()->latest('id')->take(3)->get();

        return view('page.berita-detail', compact('artikel', 'lainnya'));
    }

    public function galeri()
    {
        $galeris = Galeri::latest()->paginate(9);

        return view('page.galeri', compact('galeris'));
    }

    // Halaman Info Pengunjung: jam, tiket, kolam, les renang, hidroterapi, lokasi, TASA Club, FAQ
    public function info()
    {
        $tiket  = KolamRenangTasa::where('nama', 'like', 'Tiket Masuk%')->orderBy('id')->get();
        $les    = KolamRenangTasa::where('kategori', 'Les Renang')->orderBy('id')->get();
        $hidro  = KolamRenangTasa::where('kategori', 'Hidroterapi')->orderBy('id')->get();

        return view('page.info', compact('tiket', 'les', 'hidro'));
    }

    public function kontak()
    {
        return view('page.kontak');
    }

    // Simpan pesan dari form kontak (dengan validasi Laravel)
    public function kontakKirim(Request $request)
    {
        $data = $request->validate([
            'nama'   => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:100'],
            'pesan'  => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Pesan::create($data);

        return redirect()->route('kontak')->with('success', 'Terima kasih! Pesan Anda telah berhasil terkirim.');
    }
}
