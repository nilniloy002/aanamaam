<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ArtWorks\ArtWorkResource;
use App\Filament\Resources\ContactEnquiries\ContactEnquiryResource;
use App\Filament\Resources\Pages\PageResource;
use App\Models\ArtWork;
use App\Models\ContactEnquiry;
use App\Models\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Website overview';

    protected ?string $description = 'A quick view of the content and messages on your website.';

    protected function getStats(): array
    {
        return [
            Stat::make('Published pages', Page::query()->published()->count())
                ->description('Manage landing and inner pages')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('primary')
                ->url(PageResource::getUrl()),
            Stat::make('Artwork in gallery', ArtWork::query()->published()->count())
                ->description('Add, reorder, or update artwork')
                ->icon(Heroicon::OutlinedPaintBrush)
                ->color('warning')
                ->url(ArtWorkResource::getUrl()),
            Stat::make('Contact enquiries', ContactEnquiry::query()->count())
                ->description('Review messages from visitors')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('success')
                ->url(ContactEnquiryResource::getUrl()),
        ];
    }
}
