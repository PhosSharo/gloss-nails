<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class WebpImageStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $disk = config('filesystems.default');

        $encoded = Image::decodePath($file->getRealPath())
            ->scaleDown(width: 1600)
            ->encodeUsingFormat(Format::WEBP, quality: 82);

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.webp';

        Storage::disk($disk)->put($path, (string) $encoded, [
            'visibility' => 'public',
        ]);

        return $path;
    }
}
