<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageStore
{
    private const MAX_WIDTH = 1920;

    private const MAX_PIXELS = 40_000_000;

    /** Menyimpan gambar unggahan: diputar sesuai EXIF, diperkecil, lalu diubah ke WebP. */
    public static function store(UploadedFile $file, string $field = 'file'): Media
    {
        $info = @getimagesize($file->getRealPath());
        if (! $info || $info[0] * $info[1] > self::MAX_PIXELS) {
            throw ValidationException::withMessages([$field => 'Gambar tidak terbaca atau dimensinya lebih dari 40 megapiksel.']);
        }

        $image = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if (! $image) {
            throw ValidationException::withMessages([$field => 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.']);
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($file->getRealPath())['Orientation'] ?? 0] ?? 0;
            $image = $angle ? imagerotate($image, $angle, 0) : $image;
        }

        if (imagesx($image) > self::MAX_WIDTH) {
            $image = imagescale($image, self::MAX_WIDTH);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 82);
        $binary = ob_get_clean();

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'gambar';
        $path = now()->format('Y/m').'/'.Str::limit($name, 80, '').'-'.Str::lower(Str::random(6)).'.webp';
        Storage::disk('media')->put($path, $binary);

        Thumbs::make($path);

        return Media::create([
            'path' => $path,
            'alt' => Str::headline($name),
            'width' => imagesx($image),
            'height' => imagesy($image),
            'size' => strlen($binary),
        ]);
    }
}
