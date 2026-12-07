<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

// Pesan masuk dari form "Kirim Pesan" di halaman Kontak (lihat & hapus)
class PesanController extends Controller
{
    public function index()
    {
        $pesans = Pesan::latest()->paginate(10);

        return view('admin.pesan.index', compact('pesans'));
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
