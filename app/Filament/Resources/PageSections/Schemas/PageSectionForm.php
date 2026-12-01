<?php

namespace App\Filament\Resources\PageSections\Schemas;

use App\Filament\Forms\Components\MediaUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Section editor')
                    ->tabs([
                        Tab::make('Content')
                            ->schema([
                                Section::make('Section content')
                                    ->description('Create a flexible block used by the selected page template.')
                                    ->schema([
                                        Select::make('page_id')->relationship('page', 'title')->searchable()->preload()->required(),
                                        TextInput::make('type')->required()->helperText('Use the existing key for this page, for example: meet, art_therapy, or approach.'),
                                        TextInput::make('eyebrow')->maxLength(120),
                                        TextInput::make('heading')->maxLength(180),
                                        RichEditor::make('content')->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList'])->columnSpanFull(),
                                    ])->columns(2),
                            ]),
                        Tab::make('Media & action')
                            ->schema([
                                Section::make('Visual and call to action')
                                    ->schema([
                                        MediaUpload::make('image_path')->directory('page-sections')->helperText('Existing website media previews here. Upload, crop, or replace it.')->columnSpanFull(),
                                        TextInput::make('image_alt')->helperText('Describe the image for screen readers.'),
                                        KeyValue::make('settings')->keyLabel('Setting')->valueLabel('Value')->helperText('For a button, add cta_label and cta_url.')->columnSpanFull(),
                                        TextInput::make('sort_order')->required()->numeric()->default(0)->helperText('You can also reorder sections from the list.'),
                                    ])->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
