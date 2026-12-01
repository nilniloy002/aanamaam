<?php

namespace App\Filament\Resources\ArtWorks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use App\Filament\Forms\Components\MediaUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ArtWorkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                RichEditor::make('description')
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList'])
                    ->columnSpanFull(),
                MediaUpload::make('image_path')
                    ->directory('artworks')
                    ->helperText('Existing website images now preview here. Upload a replacement or drag in a new image.')
                    ->required(),
                TextInput::make('alt_text'),
                TextInput::make('category'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                DateTimePicker::make('published_at'),
            ]);
    }
}
