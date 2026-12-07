<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaan';

    protected $fillable = [
        'nama_perusahaan', 'tagline', 'deskripsi', 'visi', 'misi',
        'alamat', 'telepon', 'email', 'instagram', 'jam_operasional', 'logo',
    ];

    // Link WhatsApp dari nomor telepon (dipakai tombol Chat WhatsApp)
    public function getWaLinkAttribute(): string
    {
        $nomor = preg_replace('/\D/', '', (string) $this->telepon);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return 'https://wa.me/' . $nomor;
    }
}
