<?php

namespace App\Providers;

use App\Models\ProfilPerusahaan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data profil perusahaan (dikelola dari admin) dikirim ke view yang membutuhkannya
        View::composer(['layouts.app', 'partials.footer', 'page.home', 'page.tentang', 'page.kontak', 'page.info'], function ($view) {
            static $profil = null;
            static $sudahDiambil = false;

            if (! $sudahDiambil) {
                $profil = ProfilPerusahaan::orderBy('id')->first();
                $sudahDiambil = true;
            }

            $view->with('profil', $profil);
        });
    }
}
