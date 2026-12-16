<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class WebpImageStorage
{
    public function store(TemporaryUploadedFile $file, string $directory): string
    {
        $disk = config('filament.default_filesystem_disk', config('filesystems.default'));

        $encoded = Image::read($file->getRealPath())
            ->scaleDown(width: 1600)
            ->encodeUsingFormat(Format::WEBP, quality: 82);

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.webp';

        Storage::disk($disk)->put($path, (string) $encoded, [
            'visibility' => 'public',
        ]);

        return $path;
    }
}
