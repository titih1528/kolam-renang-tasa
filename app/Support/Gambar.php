<?php

namespace App\Support;

/**
 * Helper gambar untuk Report PDF.
 * Gambar diperkecil memakai GD lalu diubah menjadi data URI (base64) supaya
 * DomPDF bisa menampilkannya dan ukuran file PDF tetap kecil.
 */
class Gambar
{
    public static function dataUri(?string $path, int $lebar = 220, bool $potong43 = false): ?string
    {
        if (! $path || ! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $full = public_path($path);

        if (! is_file($full)) {
            return null;
        }

        try {
            $info = @getimagesize($full);

            if (! $info) {
                return null;
            }

            $src = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($full),
                IMAGETYPE_PNG  => @imagecreatefrompng($full),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($full) : false,
                default        => false,
            };

            if (! $src) {
                return null;
            }

            [$w, $h] = [imagesx($src), imagesy($src)];

            // Opsional: potong bagian tengah gambar ke rasio 4:3 supaya semua foto di tabel seragam
            if ($potong43) {
                $targetH = (int) round($w * 3 / 4);

                if ($targetH <= $h) {
                    $src = imagecrop($src, ['x' => 0, 'y' => (int) (($h - $targetH) / 2), 'width' => $w, 'height' => $targetH]) ?: $src;
                } else {
                    $targetW = (int) round($h * 4 / 3);
                    $src = imagecrop($src, ['x' => (int) (($w - $targetW) / 2), 'y' => 0, 'width' => $targetW, 'height' => $h]) ?: $src;
                }

                [$w, $h] = [imagesx($src), imagesy($src)];
            }

            $lebarBaru = min($lebar, $w);
            $tinggiBaru = (int) round($h * ($lebarBaru / $w));

            $dst = imagecreatetruecolor($lebarBaru, $tinggiBaru);
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // latar putih untuk PNG transparan
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $w, $h);

            ob_start();
            imagejpeg($dst, null, 75);
            $jpeg = ob_get_clean();

            imagedestroy($src);
            imagedestroy($dst);

            return 'data:image/jpeg;base64,' . base64_encode($jpeg);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
