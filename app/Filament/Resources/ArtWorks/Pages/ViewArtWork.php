<?php

namespace App\Filament\Resources\ArtWorks\Pages;

use App\Filament\Resources\ArtWorks\ArtWorkResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewArtWork extends ViewRecord
{
    protected static string $resource = ArtWorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
