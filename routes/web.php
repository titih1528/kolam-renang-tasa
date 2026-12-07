<?php

use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KolamRenangTasaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (Company Profile)
|--------------------------------------------------------------------------
*/
Route::get('/', [KolamRenangTasaController::class, 'home'])->name('home');
Route::get('/tentang', [KolamRenangTasaController::class, 'tentang'])->name('tentang');
Route::get('/wahana-fasilitas', [KolamRenangTasaController::class, 'index'])->name('wahana.index');
Route::get('/wahana-fasilitas/{id}', [KolamRenangTasaController::class, 'show'])->name('wahana.show');
Route::get('/info', [KolamRenangTasaController::class, 'info'])->name('info');
Route::get('/berita', [KolamRenangTasaController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [KolamRenangTasaController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [KolamRenangTasaController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [KolamRenangTasaController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [KolamRenangTasaController::class, 'kontakKirim'])->name('kontak.kirim');

/*
|--------------------------------------------------------------------------
| Autentikasi manual (Session)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware 'admin')
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Report PDF (harus didaftarkan sebelum resource layanan)
    Route::get('layanan/cetak-pdf', [LayananController::class, 'cetakPdf'])->name('layanan.pdf');

    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('artikel', ArtikelController::class)->except('show');
    Route::resource('galeri', GaleriController::class)->except('show');
    Route::resource('profil', ProfilController::class)->except('show');

    Route::get('pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::delete('pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');
});
