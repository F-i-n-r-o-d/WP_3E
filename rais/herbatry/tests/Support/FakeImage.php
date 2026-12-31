<?php

namespace Tests\Support;

use Illuminate\Http\UploadedFile;

class FakeImage
{
    // Platný PNG 1×1 px – testy tak nepotřebují rozšíření GD
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    public static function png(string $name = 'photo.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(self::PNG));
    }
}
