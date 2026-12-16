<?php

namespace App\Support\Filament\Concerns;

use App\Services\WebpImageStorage;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait StoresWebpUploads
{
    protected static function webpImageUpload(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk(config('filament.default_filesystem_disk'))
            ->directory($directory)
            ->visibility('public')
            ->saveUploadedFileUsing(function (TemporaryUploadedFile $file) use ($directory): string {
                return app(WebpImageStorage::class)->store($file, $directory);
            });
    }
}
