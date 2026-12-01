<?php

namespace App\Filament\Resources\ArtWorks\Pages;

use App\Filament\Resources\ArtWorks\ArtWorkResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditArtWork extends EditRecord
{
    protected static string $resource = ArtWorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
