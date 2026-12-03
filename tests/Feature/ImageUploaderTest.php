<?php

namespace Tests\Feature;

use App\Support\ImageUploader;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploaderTest extends TestCase
{
    public function test_the_stored_extension_comes_from_the_detected_mime_type(): void
    {
        Storage::fake('public');

        // Nama file dari klien berakhiran .php, isinya gambar JPEG yang sah.
        // Kalau ekstensi diambil dari nama kiriman, file tersimpan sebagai .php
        // di disk publik dan bisa dieksekusi web server.
        $file = UploadedFile::fake()->image('foto.php', 20, 20);

        $path = ImageUploader::store($file, 'ppdb/test');

        $this->assertStringEndsWith('.jpg', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_unknown_extensions_fall_back_to_jpg(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('foto.bmp', 20, 20);

        $path = ImageUploader::store($file, 'ppdb/test');

        $this->assertStringEndsWith('.jpg', $path);
    }
}
