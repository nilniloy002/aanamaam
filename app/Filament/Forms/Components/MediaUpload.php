<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;

class MediaUpload extends FileUpload
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->image()
            ->disk('public')
            ->fetchFileInformation(false)
            ->imageEditor()
            ->openable()
            ->downloadable()
            ->getUploadedFileUsing(static function (string $file): array {
                $isManagedMedia = Storage::disk('public')->exists($file);

                return [
                    'name' => basename($file),
                    'size' => 0,
                    'type' => 'image/*',
                    'url' => $isManagedMedia ? Storage::disk('public')->url($file) : asset($file),
                ];
            });
    }
}
