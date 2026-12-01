<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previewLivePage')
                ->label('Preview live page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url(function (): string {
                    $route = match ($this->record->slug) {
                        'home' => 'home',
                        'about-anowara' => 'about',
                        'art-therapy' => 'art-therapy',
                        'neurodiversity' => 'neurodiversity',
                        'my-art' => 'my-art',
                        'resources' => 'resources',
                        'contact' => 'contact',
                        default => 'home',
                    };

                    return route($route);
                })
                ->openUrlInNewTab(),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
