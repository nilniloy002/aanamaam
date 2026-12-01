<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Website setting')
                    ->description('Manage global contact information, social profiles, analytics and default SEO without editing code.')
                    ->schema([
                        Select::make('group')
                            ->options(['general' => 'General', 'contact' => 'Contact details', 'social' => 'Social media', 'tracking' => 'Analytics & pixels', 'seo' => 'SEO defaults'])
                            ->required()
                            ->default('general'),
                        TextInput::make('key')
                            ->required()
                            ->helperText('Examples: contact_email, instagram_url, google_analytics_id, meta_pixel_id.'),
                        Textarea::make('value')
                            ->rows(5)
                            ->columnSpanFull(),
                        Select::make('type')
                            ->options(['text' => 'Text', 'url' => 'URL', 'html' => 'Tracking code / HTML'])
                            ->required()
                            ->default('text'),
                    ])
                    ->columns(2),
            ]);
    }
}
