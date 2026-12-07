<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    protected $table = 'artikel';

    protected $fillable = ['judul', 'slug', 'isi', 'gambar', 'penulis'];

    // Dipakai di view: $artikel->ringkasan
    public function getRingkasanAttribute(): string
    {
        return Str::limit(strip_tags($this->isi), 120);
    }

    // Membuat slug unik dari judul (judul sama -> judul-2, judul-3, dst)
    public static function buatSlug(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
