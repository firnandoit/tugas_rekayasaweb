<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageUploader
{
    /**
     * Store an uploaded image on the public disk, downscaled to max 1600px wide, quality 80.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        // Ekstensi diambil dari hasil deteksi MIME di server, bukan dari nama file
        // kiriman. Kalau memakai getClientOriginalExtension(), file bernama
        // "foto.php" yang isinya gambar sah akan tersimpan sebagai .php di disk publik.
        $extension = strtolower((string) $file->extension());

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $extension = 'jpg';
        }

        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        $path = trim($directory, '/').'/'.Str::random(24).'.'.$extension;

        Storage::disk('public')->makeDirectory(dirname($path));

        $image = ImageManager::usingDriver(Driver::class)
            ->decodePath($file->getRealPath())
            ->scaleDown(width: 1600);

        $fullPath = Storage::disk('public')->path($path);

        if (in_array($extension, ['png', 'gif'], true)) {
            $image->save($fullPath);
        } else {
            $image->save($fullPath, quality: 80);
        }

        return $path;
    }

    public static function storeFile(UploadedFile $file, string $directory): string
    {
        return $file->store(trim($directory, '/'), 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
