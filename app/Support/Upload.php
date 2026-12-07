<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Helper upload gambar. File disimpan langsung di folder public/uploads/<folder>
 * sehingga bisa ditampilkan dengan asset() tanpa perlu "php artisan storage:link".
 */
class Upload
{
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    // Hanya menghapus file hasil upload (uploads/...), gambar bawaan (img/...) tidak disentuh
    public static function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);

            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
