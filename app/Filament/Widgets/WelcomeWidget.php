<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ArtWorks\ArtWorkResource;
use App\Filament\Resources\Pages\PageResource;
use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected string $view = 'filament.widgets.welcome-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -10;

    protected function getViewData(): array
    {
        return [
            'pagesUrl' => PageResource::getUrl(),
            'artworksUrl' => ArtWorkResource::getUrl(),
            'settingsUrl' => route('filament.admin.pages.settings'),
            'siteUrl' => url('/'),
        ];
    }
}
