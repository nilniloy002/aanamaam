<?php

namespace App\Filament\Resources\ArtWorks\Pages;

use App\Filament\Resources\ArtWorks\ArtWorkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArtWorks extends ListRecords
{
    protected static string $resource = ArtWorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
