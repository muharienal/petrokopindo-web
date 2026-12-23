<?php

namespace App\Support;

/** Versi kecil dari gambar, supaya kartu dan layar HP tidak memuat foto ukuran penuh. */
class Thumbs
{
    public const WIDTHS = [480, 960];

    public static function path(string $file, int $width): string
    {
        return "_w/$width/".ltrim($file, '/');
    }

    /** Membuat versi yang belum ada atau lebih tua dari aslinya. Mengembalikan jumlah file baru. */
    public static function make(string $file): int
    {
        $source = public_path('media/'.$file);
        $info = @getimagesize($source);
        if (! $info || ! function_exists('imagewebp') || $info[0] * $info[1] > 40_000_000) {
            return 0;
        }

        $image = null;
        $made = 0;
        foreach (self::WIDTHS as $width) {
            $target = public_path('media/'.self::path($file, $width));
            if ($info[0] < $width * 1.2 || (is_file($target) && filemtime($target) >= filemtime($source))) {
                continue;
            }
            $image ??= @imagecreatefromstring(file_get_contents($source));
            if (! $image) {
                return $made;
            }
            imagepalettetotruecolor($image);
            $small = imagescale($image, $width, -1, IMG_BICUBIC);
            imagealphablending($small, false);
            imagesavealpha($small, true);
            if (! is_dir(dirname($target))) {
                mkdir(dirname($target), 0755, true);
            }
            $made += (int) imagewebp($small, $target, 80);
        }

        return $made;
    }

    public static function delete(string $file): void
    {
        foreach (self::WIDTHS as $width) {
            @unlink(public_path('media/'.self::path($file, $width)));
        }
    }
}
