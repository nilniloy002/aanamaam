<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use App\Filament\Forms\Components\MediaUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Page editor')
                    ->tabs([
                        Tab::make('Page details')
                            ->schema([
                                Section::make('Page identity')
                                    ->description('The internal page details and publishing controls.')
                                    ->schema([
                                        TextInput::make('title')->required()->live(onBlur: true),
                                        TextInput::make('slug')->required()->unique(ignoreRecord: true),
                                        Select::make('template')->options(['home' => 'Home', 'about' => 'About', 'standard' => 'Standard', 'my-art' => 'My Art', 'resources' => 'Resources', 'contact' => 'Contact'])->required()->default('standard'),
                                        Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->required()->default('draft'),
                                        DateTimePicker::make('published_at')->native(false),
                                    ])->columns(2),
                            ]),
                        Tab::make('Hero')
                            ->schema([
                                Section::make('Hero content')
                                    ->description('This is the opening content visitors see for this page.')
                                    ->schema([
                                        TextInput::make('hero_eyebrow')->maxLength(120),
                                        TextInput::make('hero_title')->maxLength(160),
                                        RichEditor::make('hero_intro')->toolbarButtons(['bold', 'italic', 'link', 'bulletList'])->columnSpanFull(),
                                        MediaUpload::make('hero_image')->directory('pages')->helperText('The existing hero image previews here. Upload a replacement, crop it, or download it.')->columnSpanFull(),
                                    ])->columns(2),
                            ]),
                        Tab::make('SEO & sharing')
                            ->schema([
                                Section::make('Search and social')
                                    ->description('Control how this page appears in Google and when shared on social media.')
                                    ->schema([
                                        TextInput::make('seo_title')->maxLength(60),
                                        Textarea::make('seo_description')->rows(4)->maxLength(160),
                                        MediaUpload::make('social_image')->directory('social')->helperText('Recommended: 1200 × 630 pixels.')->columnSpanFull(),
                                    ])->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
