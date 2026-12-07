<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KolamRenangTasa;
use App\Models\Pesan;
use App\Models\ProfilPerusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        $total = [
            'layanan' => KolamRenangTasa::count(),
            'artikel' => Artikel::count(),
            'galeri'  => Galeri::count(),
            'profil'  => ProfilPerusahaan::count(),
            'pesan'   => Pesan::count(),
        ];

        $artikelTerbaru = Artikel::latest()->take(5)->get();
        $pesanTerbaru   = Pesan::latest()->take(5)->get();

        return view('admin.dashboard', compact('total', 'artikelTerbaru', 'pesanTerbaru'));
    }
}
