<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KolamRenangTasa extends Model
{
    protected $table = 'kolam_renang_tasa';

    // WAJIB sama persis dengan nama kolom di migration
    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'foto',
        'jam_operasional',
    ];

    // Dipakai di view: $item->harga_format
    public function getHargaFormatAttribute(): string
    {
        return $this->harga == 0
            ? 'Gratis / Inklusif'
            : 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
